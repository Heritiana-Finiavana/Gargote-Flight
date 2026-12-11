<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;

class Plat
{
    /**
     * Liste paginée des plats actifs avec filtres optionnels (recherche, catégorie, disponibilité).
     */
    public static function paginate(array $filters = [], int $page = 1, int $perPage = 10): array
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

        if (!empty($filters['category_id'])) {
            $where[] = 'p.category_id = :category_id';
            $params[':category_id'] = (int) $filters['category_id'];
        }

        if (isset($filters['available']) && $filters['available'] !== '') {
            $where[] = 'p.is_available = :available';
            $params[':available'] = (int) $filters['available'];
        }

        $whereSql = implode(' AND ', $where);

        $sortMap = [
            'name' => 'p.name',
            'category' => 'c.name',
            'price' => 'p.price',
            'stock' => 'COALESCE(s.quantity, 0)',
            'available' => 'p.is_available',
        ];
        $sortBy = $sortMap[$filters['sort'] ?? ''] ?? 'p.name';
        $sortDir = strtoupper((string) ($filters['dir'] ?? 'ASC')) === 'DESC' ? 'DESC' : 'ASC';

        $countStmt = Flight::db()->prepare("SELECT COUNT(*) FROM plats p WHERE {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT p.id, p.name, p.price, p.category_id, p.is_available,
                       c.name AS category_name,
                       COALESCE(s.quantity, 0) AS stock_quantity,
                       COALESCE(s.min_threshold, 5) AS min_threshold
                FROM plats p
                LEFT JOIN categories c ON c.id = p.category_id
                LEFT JOIN stocks s ON s.plat_id = p.id
                WHERE {$whereSql}
                ORDER BY {$sortBy} {$sortDir}, p.id ASC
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
     * Liste les plats actifs avec filtres optionnels (recherche, catégorie, disponibilité).
     */
    public static function all(array $filters = []): array
    {
        $sql = 'SELECT p.id, p.name, p.price, p.category_id, p.is_available,
                       c.name AS category_name,
                       COALESCE(s.quantity, 0) AS stock_quantity
                FROM plats p
                LEFT JOIN categories c ON c.id = p.category_id
                LEFT JOIN stocks s ON s.plat_id = p.id
                WHERE p.deleted_at IS NULL';
        $params = [];

        if (!empty($filters['q'])) {
            $sql .= ' AND p.name LIKE :q';
            $params[':q'] = '%' . trim((string) $filters['q']) . '%';
        }

        if (!empty($filters['category_id'])) {
            $sql .= ' AND p.category_id = :category_id';
            $params[':category_id'] = (int) $filters['category_id'];
        }

        if (isset($filters['available']) && $filters['available'] !== '') {
            $sql .= ' AND p.is_available = :available';
            $params[':available'] = (int) $filters['available'];
        }

        $sql .= ' ORDER BY c.name ASC, p.name ASC';

        $stmt = Flight::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Trouve un plat actif par son identifiant.
     */
    public static function find(int $id): ?array
    {
        $stmt = Flight::db()->prepare(
            'SELECT p.id, p.name, p.price, p.category_id, p.is_available, c.name AS category_name
             FROM plats p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.id = :id AND p.deleted_at IS NULL'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Crée un nouveau plat et retourne son identifiant.
     */
    public static function create(array $data): int
    {
        $stmt = Flight::db()->prepare(
            'INSERT INTO plats (name, price, category_id, is_available) VALUES (:name, :price, :category_id, :is_available)'
        );
        $stmt->execute([
            ':name' => trim((string) $data['name']),
            ':price' => (float) $data['price'],
            ':category_id' => !empty($data['category_id']) ? (int) $data['category_id'] : null,
            ':is_available' => 0,
        ]);
        $newId = (int) Flight::db()->lastInsertId();
        Stock::ensureExists($newId, 0);
        return $newId;
    }

    /**
     * Met à jour un plat existant.
     */
    public static function update(int $id, array $data): bool
    {
        $stmt = Flight::db()->prepare(
            'UPDATE plats SET name = :name, price = :price, category_id = :category_id, is_available = :is_available
             WHERE id = :id AND deleted_at IS NULL'
        );
        return $stmt->execute([
            ':id' => $id,
            ':name' => trim((string) $data['name']),
            ':price' => (float) $data['price'],
            ':category_id' => !empty($data['category_id']) ? (int) $data['category_id'] : null,
            ':is_available' => !empty($data['is_available']) ? 1 : 0,
        ]);
    }

    /**
     * Inverse la disponibilité (en stock / en rupture) d'un plat.
     */
    public static function toggleAvailability(int $id): bool
    {
        $stmt = Flight::db()->prepare(
            'UPDATE plats SET is_available = CASE WHEN is_available = 1 THEN 0 ELSE 1 END
             WHERE id = :id AND deleted_at IS NULL'
        );
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Suppression logique d'un plat.
     */
    public static function softDelete(int $id): bool
    {
        $stmt = Flight::db()->prepare(
            'UPDATE plats SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id AND deleted_at IS NULL'
        );
        return $stmt->execute([':id' => $id]);
    }

    public static function countTrashed(): int
    {
        return (int) Flight::db()->query('SELECT COUNT(*) FROM plats WHERE deleted_at IS NOT NULL')->fetchColumn();
    }

    public static function paginateTrashed(int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $offset = ($page - 1) * $perPage;
        $total = self::countTrashed();

        $stmt = Flight::db()->prepare(
            'SELECT p.id, p.name, p.price, p.deleted_at, c.name AS category_name
             FROM plats p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.deleted_at IS NOT NULL
             ORDER BY p.deleted_at DESC
             LIMIT :limit OFFSET :offset'
        );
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

    public static function findTrashed(int $id): ?array
    {
        $stmt = Flight::db()->prepare('SELECT id, name, deleted_at FROM plats WHERE id = :id AND deleted_at IS NOT NULL');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function restore(int $id): bool
    {
        $stmt = Flight::db()->prepare('UPDATE plats SET deleted_at = NULL WHERE id = :id AND deleted_at IS NOT NULL');
        return $stmt->execute([':id' => $id]);
    }

    public static function forceDelete(int $id): bool
    {
        $stmt = Flight::db()->prepare('DELETE FROM plats WHERE id = :id AND deleted_at IS NOT NULL');
        return $stmt->execute([':id' => $id]);
    }
}
