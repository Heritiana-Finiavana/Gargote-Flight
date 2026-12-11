<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;
use RuntimeException;

class Stock
{
    /**
     * Liste paginée des stocks par plat avec filtres.
     */
    public static function paginateStocks(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $offset = ($page - 1) * $perPage;

        $where = ['p.deleted_at IS NULL'];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = 'p.name LIKE :q';
            $params[':q'] = '%' . trim((string) $filters['q']) . '%';
        }

        $stateCondition = self::stateConditionSql(
            (string) ($filters['state'] ?? '')
        );

        if ($stateCondition !== null) {
            $where[] = $stateCondition;
        }

        $whereSql = implode(' AND ', $where);

        $sortMap = [
            'plat' => 'p.name',
            'category' => 'c.name',
            'quantity' => 'COALESCE(s.quantity, 0)',
            'available' => 'p.is_available',
        ];
        $sortBy = $sortMap[$filters['sort'] ?? ''] ?? 'COALESCE(s.quantity, 0)';
        $sortDir = strtoupper((string) ($filters['dir'] ?? 'ASC')) === 'DESC' ? 'DESC' : 'ASC';

        $countStmt = Flight::db()->prepare(
            "SELECT COUNT(*) FROM plats p LEFT JOIN stocks s ON s.plat_id = p.id WHERE {$whereSql}"
        );
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT p.id AS plat_id, p.name AS plat_name, p.price, p.is_available,
                       c.name AS category_name,
                       COALESCE(s.quantity, 0) AS quantity,
                       COALESCE(s.min_threshold, 5) AS min_threshold,
                       s.updated_at
                FROM plats p
                LEFT JOIN stocks s ON s.plat_id = p.id
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE {$whereSql}
                ORDER BY {$sortBy} {$sortDir}, p.name ASC
                LIMIT :limit OFFSET :offset";

        $stmt = Flight::db()->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    /**
     * Liste paginée des mouvements de stock (entrées et sorties).
     */
    public static function paginateMovements(int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $offset = ($page - 1) * $perPage;

        $total = (int) Flight::db()->query('SELECT COUNT(*) FROM stock_movements')->fetchColumn();

        $sql = 'SELECT m.id, m.plat_id, m.type, m.quantity, m.reason, m.order_id, m.created_at,
                       p.name AS plat_name, u.name AS user_name
                FROM stock_movements m
                LEFT JOIN plats p ON p.id = m.plat_id
                LEFT JOIN users u ON u.id = m.user_id
                ORDER BY m.created_at DESC, m.id DESC
                LIMIT :limit OFFSET :offset';

        $stmt = Flight::db()->prepare($sql);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    /**
     * Retourne la quantité actuelle en stock d'un plat.
     */
    public static function getQuantity(int $platId): int
    {
        $stmt = Flight::db()->prepare('SELECT quantity FROM stocks WHERE plat_id = :plat_id');
        $stmt->execute([':plat_id' => $platId]);
        $val = $stmt->fetchColumn();
        return $val !== false ? (int) $val : 0;
    }

    /**
     * Initialise une ligne de stock pour un plat s'il n'en a pas encore.
     */
    public static function ensureExists(int $platId, int $initialQty = 0): void
    {
        $db = Flight::db();
        $stmt = $db->prepare('INSERT OR IGNORE INTO stocks (plat_id, quantity) VALUES (:plat_id, :quantity)');
        $stmt->execute([':plat_id' => $platId, ':quantity' => max(0, $initialQty)]);
    }

    /**
     * Enregistre une entrée de stock et rend le plat disponible si quantité > 0.
     */
    public static function addEntry(int $platId, int $quantity, string $reason = '', ?int $userId = null): void
    {
        if ($quantity <= 0) {
            throw new RuntimeException('La quantité d\'entrée doit être strictement positive.');
        }

        $db = Flight::db();
        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }

        try {
            self::ensureExists($platId, 0);

            $upd = $db->prepare(
                'UPDATE stocks SET quantity = quantity + :qty, updated_at = CURRENT_TIMESTAMP WHERE plat_id = :plat_id'
            );
            $upd->execute([':qty' => $quantity, ':plat_id' => $platId]);

            $mov = $db->prepare(
                'INSERT INTO stock_movements (plat_id, type, quantity, reason, user_id)
                 VALUES (:plat_id, \'ENTREE\', :qty, :reason, :user_id)'
            );
            $mov->execute([
                ':plat_id' => $platId,
                ':qty' => $quantity,
                ':reason' => $reason !== '' ? $reason : 'Approvisionnement',
                ':user_id' => $userId,
            ]);

            self::syncPlatAvailability($platId);

            if ($startedTx) {
                $db->commit();
            }
        } catch (\Throwable $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Déduit une quantité de stock lors d'une commande et met à jour la disponibilité du plat.
     */
    public static function deductForOrder(int $platId, int $quantity, int $orderId, ?int $userId = null): void
    {
        if ($quantity <= 0) {
            throw new RuntimeException('La quantité commandée doit être positive.');
        }

        $db = Flight::db();
        $current = self::getQuantity($platId);
        if ($current < $quantity) {
            $platStmt = $db->prepare('SELECT name FROM plats WHERE id = :id');
            $platStmt->execute([':id' => $platId]);
            $platName = (string) ($platStmt->fetchColumn() ?: "#{$platId}");
            throw new RuntimeException("Stock insuffisant pour « {$platName} » (disponible : {$current}, demandé : {$quantity}).");
        }

        $upd = $db->prepare(
            'UPDATE stocks SET quantity = quantity - :qty, updated_at = CURRENT_TIMESTAMP WHERE plat_id = :plat_id'
        );
        $upd->execute([':qty' => $quantity, ':plat_id' => $platId]);

        $mov = $db->prepare(
            'INSERT INTO stock_movements (plat_id, type, quantity, reason, order_id, user_id)
             VALUES (:plat_id, \'SORTIE\', :qty, :reason, :order_id, :user_id)'
        );
        $mov->execute([
            ':plat_id' => $platId,
            ':qty' => $quantity,
            ':reason' => "Sortie commande #{$orderId}",
            ':order_id' => $orderId,
            ':user_id' => $userId,
        ]);

        self::syncPlatAvailability($platId);
    }

    /**
     * Réintègre le stock lors de l'annulation d'une commande.
     */
    public static function restoreForOrder(int $orderId, ?int $userId = null): void
    {
        $db = Flight::db();
        $linesStmt = $db->prepare('SELECT plat_id, quantity FROM orders_lines WHERE order_id = :order_id');
        $linesStmt->execute([':order_id' => $orderId]);
        $lines = $linesStmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($lines as $line) {
            self::addEntry(
                (int) $line['plat_id'],
                (int) $line['quantity'],
                "Annulation commande #{$orderId}",
                $userId
            );
        }
    }

    /**
     * Synchronise plats.is_available avec la quantité en stock (> 0 => 1, sinon 0).
     */
    public static function syncPlatAvailability(int $platId): void
    {
        $qty = self::getQuantity($platId);
        $available = $qty > 0 ? 1 : 0;
        $stmt = Flight::db()->prepare('UPDATE plats SET is_available = :avail WHERE id = :id');
        $stmt->execute([':avail' => $available, ':id' => $platId]);
    }

    /**
     * Retourne la condition SQL d'un état de stock.
     *
     * L'alias "s" désigne la table stocks.
     */
    public static function stateConditionSql(string $state): ?string
    {
        return match ($state) {
            'rupture' => 'COALESCE(s.quantity, 0) <= 0',

            'low' => '
            COALESCE(s.quantity, 0) > 0
            AND COALESCE(s.quantity, 0) <= COALESCE(s.min_threshold, 5)
        ',

            'ok' => '
            COALESCE(s.quantity, 0) > COALESCE(s.min_threshold, 5)
        ',

            default => null,
        };
    }
}
