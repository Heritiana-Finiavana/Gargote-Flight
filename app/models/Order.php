<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;

class Order
{
    public const CANCELLED_STATUS = 'ANNULEE';

    public const STATUSES = [
        'EN_ATTENTE' => 'En attente',
        'EN_PREPARATION' => 'En préparation',
        'SERVIE' => 'Servie',
        'PAYEE' => 'Payée',
        'ANNULEE' => 'Annulée',
    ];

    public const OVERDUE_STATUSES = [
        'EN_ATTENTE',
        'EN_PREPARATION',
    ];

    public const ALLOWED_TRANSITIONS = [
        'EN_ATTENTE' => ['EN_PREPARATION', 'ANNULEE'],
        'EN_PREPARATION' => ['SERVIE', 'ANNULEE'],
        'SERVIE' => ['PAYEE', 'ANNULEE'],
        'PAYEE' => [],
        'ANNULEE' => [],
    ];

    /**
     * Retourne la liste des prochains statuts autorisés depuis un statut donné.
     */
    public static function allowedNextStatuses(string $currentStatus): array
    {
        return self::ALLOWED_TRANSITIONS[$currentStatus] ?? [];
    }

    /**
     * Vérifie si la transition entre deux statuts est autorisée côté serveur.
     */
    public static function canTransition(string $from, string $to): bool
    {
        if (!array_key_exists($to, self::STATUSES)) {
            return false;
        }
        return in_array($to, self::allowedNextStatuses($from), true);
    }

    /**
     * Enregistre un changement de statut dans l'historique.
     */
    public static function recordStatusHistory(int $orderId, ?string $oldStatus, string $newStatus, ?int $userId = null): void
    {
        $stmt = Flight::db()->prepare(
            'INSERT INTO order_status_history (order_id, old_status, new_status, user_id)
             VALUES (:order_id, :old_status, :new_status, :user_id)'
        );
        $stmt->execute([
            ':order_id' => $orderId,
            ':old_status' => $oldStatus,
            ':new_status' => $newStatus,
            ':user_id' => $userId,
        ]);
    }

    /**
     * Retourne l'historique chronologique des statuts d'une commande.
     */
    public static function findStatusHistory(int $orderId): array
    {
        $stmt = Flight::db()->prepare(
            'SELECT h.id, h.order_id, h.old_status, h.new_status, h.user_id, h.created_at,
                    u.name AS user_name
             FROM order_status_history h
             LEFT JOIN users u ON u.id = h.user_id
             WHERE h.order_id = :order_id
             ORDER BY h.created_at ASC, h.id ASC'
        );
        $stmt->execute([':order_id' => $orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Construit les conditions SQL communes aux commandes et au dashboard.
     */
    public static function buildCommonWhere(
        array $filters,
        array &$params,
        bool $excludeCancelled = true
    ): string {
        $where = [
            'o.deleted_at IS NULL',
        ];

        if (!empty($filters['status']) && array_key_exists($filters['status'], self::STATUSES)) {
            $where[] = 'o.status = :status';
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['date_from'])) {
            $where[] = 'o.date_order >= :date_from';
            $params[':date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $where[] = 'o.date_order <= :date_to';
            $params[':date_to'] = $filters['date_to'];
        }

        if (
            $excludeCancelled
            && (($filters['status'] ?? '') !== self::CANCELLED_STATUS)
        ) {
            $where[] = 'o.status <> :excluded_status';
            $params[':excluded_status'] = self::CANCELLED_STATUS;
        }

        return implode(' AND ', $where);
    }

    /**
     * Construit le filtre SQL des commandes en retard.
     */
    public static function buildOverdueWhere(
        string $today,
        array &$params
    ): string {
        $params[':overdue_today'] = $today;
        $params[':overdue_status_waiting'] = self::OVERDUE_STATUSES[0];
        $params[':overdue_status_preparation'] = self::OVERDUE_STATUSES[1];

        return "
        o.deleted_at IS NULL
        AND o.status IN (
            :overdue_status_waiting,
            :overdue_status_preparation
        )
        AND o.date_order < :overdue_today
    ";
    }

    public static function totalAmountSql(): string
    {
        return 'COALESCE(SUM(ol.quantity * ol.unit_price), 0)';
    }

    /**
     * Liste paginée des commandes avec recherche, filtres et tri sécurisé.
     */
    public static function paginate(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $offset = ($page - 1) * $perPage;

        $params = [];

        if (!empty($filters['overdue'])) {

            $where = [
                self::buildOverdueWhere(date('Y-m-d'), $params),
            ];

            if (
                !empty($filters['status'])
                && array_key_exists($filters['status'], self::STATUSES)
            ) {
                $where[] = 'o.status = :status';
                $params[':status'] = $filters['status'];
            }
        } else {
            $where = [
                self::buildCommonWhere($filters, $params, true),
            ];
        }

        if (!empty($filters['q'])) {
            $where[] = '
        (
            o.table_number LIKE :q
            OR c.name LIKE :q
            OR CAST(o.id AS TEXT) LIKE :q
        )
    ';
            $params[':q'] = '%' . trim((string) $filters['q']) . '%';
        }

        $whereSql = implode(' AND ', $where);

        $sortMap = [
            'id' => 'o.id',
            'date_order' => 'o.date_order',
            'table_number' => 'o.table_number',
            'total_amount' => 'total_amount',
            'status' => 'o.status',
        ];
        $sortBy = $sortMap[$filters['sort'] ?? ''] ?? 'o.date_order';
        $sortDir = strtoupper((string) ($filters['dir'] ?? 'DESC')) === 'ASC' ? 'ASC' : 'DESC';

        $countSql = "SELECT COUNT(*)
                     FROM orders o
                     LEFT JOIN customers c ON c.id = o.customer_id
                     WHERE {$whereSql}";
        $countStmt = Flight::db()->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT o.id, o.table_number, o.status, o.date_order,
                       c.name AS customer_name, u.name AS user_name,
                       " . self::totalAmountSql() . " AS total_amount,
                       COUNT(ol.id) AS lines_count
                FROM orders o
                LEFT JOIN customers c ON c.id = o.customer_id
                LEFT JOIN users u ON u.id = o.user_id
                LEFT JOIN orders_lines ol ON ol.order_id = o.id
                WHERE {$whereSql}
                GROUP BY o.id, o.table_number, o.status, o.date_order, c.name, u.name
                ORDER BY {$sortBy} {$sortDir}, o.id DESC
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
     * Retourne une commande avec ses lignes de plats et le montant total.
     */
    public static function findWithLines(int $id): ?array
    {
        $stmt = Flight::db()->prepare(
            'SELECT o.id, o.customer_id, o.user_id, o.table_number, o.status, o.date_order,
                    c.name AS customer_name, c.phone AS customer_phone, c.email AS customer_email,
                    u.name AS user_name
             FROM orders o
             LEFT JOIN customers c ON c.id = o.customer_id
             LEFT JOIN users u ON u.id = o.user_id
             WHERE o.id = :id AND o.deleted_at IS NULL'
        );
        $stmt->execute([':id' => $id]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            return null;
        }

        $linesStmt = Flight::db()->prepare(
            'SELECT ol.id, ol.plat_id, ol.quantity, ol.unit_price,
                    (ol.quantity * ol.unit_price) AS line_total,
                    p.name AS plat_name
             FROM orders_lines ol
             LEFT JOIN plats p ON p.id = ol.plat_id
             WHERE ol.order_id = :order_id
             ORDER BY ol.id ASC'
        );
        $linesStmt->execute([':order_id' => $id]);
        $lines = $linesStmt->fetchAll(PDO::FETCH_ASSOC);

        $total = 0.0;
        foreach ($lines as $line) {
            $total += (float) $line['line_total'];
        }

        $order['lines'] = $lines;
        $order['total_amount'] = $total;

        return $order;
    }

    /**
     * Crée une commande avec ses lignes et déduit automatiquement les stocks.
     */
    public static function createWithLines(array $data, array $lines, ?int $userId = null): int
    {
        $db = Flight::db();
        $db->beginTransaction();

        try {
            $stmt = $db->prepare(
                'INSERT INTO orders (customer_id, user_id, table_number, status, date_order)
                 VALUES (:customer_id, :user_id, :table_number, :status, :date_order)'
            );
            $stmt->execute([
                ':customer_id' => !empty($data['customer_id']) ? (int) $data['customer_id'] : null,
                ':user_id' => $userId,
                ':table_number' => trim((string) $data['table_number']),
                ':status' => 'EN_ATTENTE',
                ':date_order' => $data['date_order'] ?: date('Y-m-d'),
            ]);
            $orderId = (int) $db->lastInsertId();

            $lineStmt = $db->prepare(
                'INSERT INTO orders_lines (order_id, plat_id, quantity, unit_price)
                 VALUES (:order_id, :plat_id, :quantity, :unit_price)'
            );

            foreach ($lines as $line) {
                $platId = (int) $line['plat_id'];
                $qty = (int) $line['quantity'];
                $unitPrice = (float) $line['unit_price'];

                Stock::deductForOrder($platId, $qty, $orderId, $userId);

                $lineStmt->execute([
                    ':order_id' => $orderId,
                    ':plat_id' => $platId,
                    ':quantity' => $qty,
                    ':unit_price' => $unitPrice,
                ]);
            }

            self::recordStatusHistory($orderId, null, 'EN_ATTENTE', $userId);

            $db->commit();
            return $orderId;
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Met à jour le statut d'une commande après contrôle de transition et enregistre l'historique.
     */
    public static function updateStatus(int $id, string $newStatus, ?int $userId = null): bool
    {
        if (!array_key_exists($newStatus, self::STATUSES)) {
            return false;
        }

        $db = Flight::db();
        $curStmt = $db->prepare('SELECT status FROM orders WHERE id = :id AND deleted_at IS NULL');
        $curStmt->execute([':id' => $id]);
        $oldStatus = $curStmt->fetchColumn();

        if ($oldStatus === false || !self::canTransition((string) $oldStatus, $newStatus)) {
            return false;
        }

        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }

        try {
            $stmt = $db->prepare(
                'UPDATE orders SET status = :status WHERE id = :id AND deleted_at IS NULL'
            );
            $stmt->execute([':status' => $newStatus, ':id' => $id]);

            self::recordStatusHistory($id, (string) $oldStatus, $newStatus, $userId);

            if ($startedTx) {
                $db->commit();
            }
            return true;
        } catch (\Throwable $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    public static function update(int $id, array $data, ?int $userId = null): bool
    {
        $db = Flight::db();
        $curStmt = $db->prepare(
            'SELECT id, customer_id, table_number, status, date_order
             FROM orders
             WHERE id = :id AND deleted_at IS NULL'
        );
        $curStmt->execute([':id' => $id]);
        $current = $curStmt->fetch(PDO::FETCH_ASSOC);

        if (!$current) {
            return false;
        }

        $tableNumber = array_key_exists('table_number', $data)
            ? trim((string) $data['table_number'])
            : (string) $current['table_number'];

        $customerId = array_key_exists('customer_id', $data)
            ? (!empty($data['customer_id']) ? (int) $data['customer_id'] : null)
            : (!empty($current['customer_id']) ? (int) $current['customer_id'] : null);

        $dateOrder = array_key_exists('date_order', $data)
            ? trim((string) $data['date_order'])
            : (string) $current['date_order'];

        $newStatus = array_key_exists('status', $data) && $data['status'] !== null
            ? strtoupper(trim((string) $data['status']))
            : null;

        if ($tableNumber === '' || $dateOrder === '') {
            return false;
        }

        if ($newStatus !== null && !array_key_exists($newStatus, self::STATUSES)) {
            return false;
        }

        $statusChanged = $newStatus !== null && $newStatus !== (string) $current['status'];
        if ($statusChanged && !self::canTransition((string) $current['status'], $newStatus)) {
            return false;
        }

        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }

        try {
            $stmt = $db->prepare(
                'UPDATE orders
                 SET customer_id = :customer_id,
                     table_number = :table_number,
                     date_order = :date_order
                 WHERE id = :id AND deleted_at IS NULL'
            );
            $stmt->execute([
                ':customer_id'  => $customerId,
                ':table_number' => $tableNumber,
                ':date_order'   => $dateOrder,
                ':id'           => $id,
            ]);

            if ($statusChanged) {
                $statusStmt = $db->prepare(
                    'UPDATE orders SET status = :status WHERE id = :id AND deleted_at IS NULL'
                );
                $statusStmt->execute([
                    ':status' => $newStatus,
                    ':id'     => $id,
                ]);

                self::recordStatusHistory($id, (string) $current['status'], $newStatus, $userId);
            }

            if ($startedTx) {
                $db->commit();
            }
            return true;
        } catch (\Throwable $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }


    public static function delete(int $id): bool
    {
        $db = Flight::db();
        $curStmt = $db->prepare(
            'SELECT id FROM orders WHERE id = :id AND deleted_at IS NULL'
        );
        $curStmt->execute([':id' => $id]);

        if ($curStmt->fetchColumn() === false) {
            return false;
        }

        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }

        try {
            $db->prepare('DELETE FROM orders_lines WHERE order_id = :order_id')
               ->execute([':order_id' => $id]);

            $db->prepare('DELETE FROM order_status_history WHERE order_id = :order_id')
               ->execute([':order_id' => $id]);

            $stmt = $db->prepare('DELETE FROM orders WHERE id = :id');
            $stmt->execute([':id' => $id]);

            if ($startedTx) {
                $db->commit();
            }

            return $stmt->rowCount() > 0;
        } catch (\Throwable $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }


    public static function valider(array $data, bool $isUpdate = false): array
    {
        $erreurs = [];

        // 1. table_number : obligatoire en création, non vide si fourni en mise à jour
        $hasTable = array_key_exists('table_number', $data);
        if (!$isUpdate || $hasTable) {
            $tableNumber = trim((string) ($data['table_number'] ?? ''));
            if ($tableNumber === '') {
                $erreurs['table_number'] = 'obligatoire';
            }
        }

        // 2. date_order : format AAAA-MM-JJ
        $hasDate = array_key_exists('date_order', $data);
        if (!$isUpdate || ($hasDate && $data['date_order'] !== null && $data['date_order'] !== '')) {
            $dateOrder = trim((string) ($data['date_order'] ?? ''));
            $dt = \DateTime::createFromFormat('Y-m-d', $dateOrder);
            if ($dateOrder === '' || !$dt || $dt->format('Y-m-d') !== $dateOrder) {
                $erreurs['date_order'] = 'date au format AAAA-MM-JJ attendue';
            }
        }

        // 3. status : doit appartenir à la liste autorisée self::STATUSES
        if (array_key_exists('status', $data) && $data['status'] !== null && $data['status'] !== '') {
            $status = strtoupper(trim((string) $data['status']));
            if (!array_key_exists($status, self::STATUSES)) {
                $erreurs['status'] = 'statut invalide';
            }
        } elseif (!$isUpdate && isset($data['status']) && $data['status'] === '') {
            $erreurs['status'] = 'statut invalide';
        }

        // 4. customer_id : optionnel, mais doit être un entier positif si renseigné
        if (array_key_exists('customer_id', $data) && $data['customer_id'] !== null && $data['customer_id'] !== '') {
            if (filter_var($data['customer_id'], FILTER_VALIDATE_INT) === false || (int) $data['customer_id'] <= 0) {
                $erreurs['customer_id'] = 'entier positif attendu';
            }
        }

        return $erreurs;
    }



}