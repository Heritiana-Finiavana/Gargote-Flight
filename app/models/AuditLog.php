<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;

class AuditLog
{
    /**
     * Liste paginée des entrées du journal d'audit.
     */
    public static function paginate(array $filters = [], int $page = 1, int $perPage = 15): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $offset = ($page - 1) * $perPage;

        $where = ['1 = 1'];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = '(a.details LIKE :q OR a.action LIKE :q OR a.entity_type LIKE :q OR u.name LIKE :q)';
            $params[':q'] = '%' . trim((string) $filters['q']) . '%';
        }

        if (!empty($filters['action'])) {
            $where[] = 'a.action = :action';
            $params[':action'] = $filters['action'];
        }

        if (!empty($filters['entity_type'])) {
            $where[] = 'a.entity_type = :entity_type';
            $params[':entity_type'] = $filters['entity_type'];
        }

        if (!empty($filters['date_from'])) {
            $where[] = 'DATE(a.created_at) >= :date_from';
            $params[':date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $where[] = 'DATE(a.created_at) <= :date_to';
            $params[':date_to'] = $filters['date_to'];
        }

        $whereSql = implode(' AND ', $where);

        $sortMap = [
            'created_at' => 'a.created_at',
            'user' => 'u.name',
            'action' => 'a.action',
            'entity_type' => 'a.entity_type',
        ];
        $sortBy = $sortMap[$filters['sort'] ?? ''] ?? 'a.created_at';
        $sortDir = strtoupper((string) ($filters['dir'] ?? 'DESC')) === 'ASC' ? 'ASC' : 'DESC';

        $countStmt = Flight::db()->prepare(
            "SELECT COUNT(*) FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id WHERE {$whereSql}"
        );
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT a.id, a.user_id, a.action, a.entity_type, a.entity_id, a.details, a.ip_address, a.created_at,
                       u.name AS user_name, u.email AS user_email
                FROM audit_logs a
                LEFT JOIN users u ON u.id = a.user_id
                WHERE {$whereSql}
                ORDER BY {$sortBy} {$sortDir}, a.id DESC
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

    public static function distinctActions(): array
    {
        return Flight::db()->query('SELECT DISTINCT action FROM audit_logs ORDER BY action ASC')->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function distinctEntityTypes(): array
    {
        return Flight::db()->query('SELECT DISTINCT entity_type FROM audit_logs ORDER BY entity_type ASC')->fetchAll(PDO::FETCH_COLUMN);
    }
}
