<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;

class Customer
{
    /**
     * Liste paginée des clients actifs avec recherche.
     */
    public static function paginate(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $offset = ($page - 1) * $perPage;

        $where = ['c.deleted_at IS NULL'];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = '(c.name LIKE :q OR c.phone LIKE :q OR c.email LIKE :q)';
            $params[':q'] = '%' . trim((string) $filters['q']) . '%';
        }

        $whereSql = implode(' AND ', $where);

        $sortMap = [
            'name' => 'c.name',
            'phone' => 'c.phone',
            'email' => 'c.email',
            'orders_count' => 'orders_count',
        ];
        $sortBy = $sortMap[$filters['sort'] ?? ''] ?? 'c.name';
        $sortDir = strtoupper((string) ($filters['dir'] ?? 'ASC')) === 'DESC' ? 'DESC' : 'ASC';

        $countStmt = Flight::db()->prepare("SELECT COUNT(*) FROM customers c WHERE {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT c.id, c.name, c.phone, c.email, c.address, c.created_at,
                       COUNT(o.id) AS orders_count
                FROM customers c
                LEFT JOIN orders o ON o.customer_id = c.id AND o.deleted_at IS NULL
                WHERE {$whereSql}
                GROUP BY c.id, c.name, c.phone, c.email, c.address, c.created_at
                ORDER BY {$sortBy} {$sortDir}, c.id ASC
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
     * Trouve un client actif par son identifiant.
     */
    public static function find(int $id): ?array
    {
        $stmt = Flight::db()->prepare(
            'SELECT id, name, phone, email, address, created_at, updated_at
             FROM customers
             WHERE id = :id AND deleted_at IS NULL'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Retourne les commandes associées à un client.
     */
    public static function findOrders(int $customerId): array
    {
        $stmt = Flight::db()->prepare(
            'SELECT o.id, o.table_number, o.status, o.date_order,
                    COALESCE(SUM(ol.quantity * ol.unit_price), 0) AS total_amount
             FROM orders o
             LEFT JOIN orders_lines ol ON ol.order_id = o.id
             WHERE o.customer_id = :customer_id AND o.deleted_at IS NULL
             GROUP BY o.id, o.table_number, o.status, o.date_order
             ORDER BY o.date_order DESC, o.id DESC'
        );
        $stmt->execute([':customer_id' => $customerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Crée un nouveau client.
     */
    public static function create(array $data): int
    {
        $stmt = Flight::db()->prepare(
            'INSERT INTO customers (name, phone, email, address) VALUES (:name, :phone, :email, :address)'
        );
        $stmt->execute([
            ':name' => trim((string) $data['name']),
            ':phone' => trim((string) ($data['phone'] ?? '')) ?: null,
            ':email' => trim((string) ($data['email'] ?? '')) ?: null,
            ':address' => trim((string) ($data['address'] ?? '')) ?: null,
        ]);
        return (int) Flight::db()->lastInsertId();
    }

    /**
     * Met à jour un client existant.
     */
    public static function update(int $id, array $data): bool
    {
        $stmt = Flight::db()->prepare(
            'UPDATE customers
             SET name = :name, phone = :phone, email = :email, address = :address, updated_at = CURRENT_TIMESTAMP
             WHERE id = :id AND deleted_at IS NULL'
        );
        return $stmt->execute([
            ':id' => $id,
            ':name' => trim((string) $data['name']),
            ':phone' => trim((string) ($data['phone'] ?? '')) ?: null,
            ':email' => trim((string) ($data['email'] ?? '')) ?: null,
            ':address' => trim((string) ($data['address'] ?? '')) ?: null,
        ]);
    }

    /**
     * Suppression logique d'un client.
     */
    public static function softDelete(int $id): bool
    {
        $stmt = Flight::db()->prepare(
            'UPDATE customers SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id AND deleted_at IS NULL'
        );
        return $stmt->execute([':id' => $id]);
    }

    public static function countTrashed(): int
    {
        return (int) Flight::db()->query('SELECT COUNT(*) FROM customers WHERE deleted_at IS NOT NULL')->fetchColumn();
    }

    public static function paginateTrashed(int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $offset = ($page - 1) * $perPage;
        $total = self::countTrashed();

        $stmt = Flight::db()->prepare(
            'SELECT id, name, phone, email, deleted_at
             FROM customers
             WHERE deleted_at IS NOT NULL
             ORDER BY deleted_at DESC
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
        $stmt = Flight::db()->prepare('SELECT id, name, deleted_at FROM customers WHERE id = :id AND deleted_at IS NOT NULL');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function restore(int $id): bool
    {
        $stmt = Flight::db()->prepare('UPDATE customers SET deleted_at = NULL WHERE id = :id AND deleted_at IS NOT NULL');
        return $stmt->execute([':id' => $id]);
    }

    public static function forceDelete(int $id): bool
    {
        $stmt = Flight::db()->prepare('DELETE FROM customers WHERE id = :id AND deleted_at IS NOT NULL');
        return $stmt->execute([':id' => $id]);
    }
}
