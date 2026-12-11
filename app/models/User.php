<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;

class User
{
    public static function find(int $id): ?array
    {
        $stmt = Flight::db()->prepare(
            'SELECT u.id, u.role_id, u.name, u.email, u.password, u.created_at, u.updated_at, u.email_verified_at,
                    r.code AS role_code, r.label AS role_label
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.id = :id AND u.deleted_at IS NULL'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Flight::db()->prepare(
            'SELECT u.id, u.role_id, u.name, u.email, u.password, r.code AS role_code
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE LOWER(u.email) = LOWER(:email) AND u.deleted_at IS NULL'
        );
        $stmt->execute([':email' => trim($email)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function emailExists(string $email, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE LOWER(email) = LOWER(:email) AND deleted_at IS NULL';
        $params = [':email' => trim($email)];
        if ($excludeId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $excludeId;
        }
        $stmt = Flight::db()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function updateProfile(int $id, string $name, string $email): bool
    {
        $stmt = Flight::db()->prepare(
            'UPDATE users SET name = :name, email = :email, updated_at = CURRENT_TIMESTAMP
             WHERE id = :id AND deleted_at IS NULL'
        );
        return $stmt->execute([
            ':id' => $id,
            ':name' => trim($name),
            ':email' => trim($email),
        ]);
    }

    public static function updatePassword(int $id, string $plainPassword): bool
    {
        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);
        $stmt = Flight::db()->prepare(
            'UPDATE users SET password = :password, updated_at = CURRENT_TIMESTAMP
             WHERE id = :id AND deleted_at IS NULL'
        );
        return $stmt->execute([
            ':id' => $id,
            ':password' => $hash,
        ]);
    }

    /**
     * Vérifie le mot de passe (compatible hash PHP et anciens mots de passe de démo).
     */
    public static function verifyPassword(string $plainPassword, string $storedPassword): bool
    {
        if (password_get_info($storedPassword)['algo'] !== null) {
            return password_verify($plainPassword, $storedPassword);
        }
        return hash_equals($storedPassword, $plainPassword);
    }

    public static function markEmailAsVerified(int $id): bool
    {
        $stmt = Flight::db()->prepare(
            'UPDATE users
         SET email_verified_at = COALESCE(email_verified_at, CURRENT_TIMESTAMP),
             updated_at = CURRENT_TIMESTAMP
         WHERE id = :id
           AND deleted_at IS NULL'
        );

        return $stmt->execute([':id' => $id]);
    }
}
    public static function paginate(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $offset = ($page - 1) * $perPage;

        $where = ['u.deleted_at IS NULL'];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = '(u.name LIKE :q OR u.email LIKE :q)';
            $params[':q'] = '%' . trim((string) $filters['q']) . '%';
        }

        if (!empty($filters['role_id'])) {
            $where[] = 'u.role_id = :role_id';
            $params[':role_id'] = (int) $filters['role_id'];
        }

        $whereSql = implode(' AND ', $where);

        $sortMap = [
            'name' => 'u.name',
            'email' => 'u.email',
            'role' => 'r.code',
            'created_at' => 'u.created_at',
        ];
        $sortBy = $sortMap[$filters['sort'] ?? ''] ?? 'u.name';
        $sortDir = strtoupper((string) ($filters['dir'] ?? 'ASC')) === 'DESC' ? 'DESC' : 'ASC';

        $countStmt = Flight::db()->prepare("SELECT COUNT(*) FROM users u WHERE {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT u.id, u.role_id, u.name, u.email, u.created_at,
                       r.code AS role_code, r.label AS role_label
                FROM users u
                JOIN roles r ON r.id = u.role_id
                WHERE {$whereSql}
                ORDER BY {$sortBy} {$sortDir}, u.id ASC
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

    public static function createByAdmin(array $data): int
    {
        $hash = password_hash((string) $data['password'], PASSWORD_DEFAULT);
        $stmt = Flight::db()->prepare(
            'INSERT INTO users (role_id, name, email, password) VALUES (:role_id, :name, :email, :password)'
        );
        $stmt->execute([
            ':role_id' => (int) $data['role_id'],
            ':name' => trim((string) $data['name']),
            ':email' => trim((string) $data['email']),
            ':password' => $hash,
        ]);
        return (int) Flight::db()->lastInsertId();
    }

    public static function updateByAdmin(int $id, array $data): bool
    {
        $sql = 'UPDATE users SET role_id = :role_id, name = :name, email = :email, updated_at = CURRENT_TIMESTAMP';
        $params = [
            ':id' => $id,
            ':role_id' => (int) $data['role_id'],
            ':name' => trim((string) $data['name']),
            ':email' => trim((string) $data['email']),
        ];

        if (!empty($data['password'])) {
            $sql .= ', password = :password';
            $params[':password'] = password_hash((string) $data['password'], PASSWORD_DEFAULT);
        }

        $sql .= ' WHERE id = :id AND deleted_at IS NULL';
        $stmt = Flight::db()->prepare($sql);
        return $stmt->execute($params);
    }

    public static function updateRole(int $id, int $roleId): bool
    {
        $stmt = Flight::db()->prepare(
            'UPDATE users SET role_id = :role_id, updated_at = CURRENT_TIMESTAMP WHERE id = :id AND deleted_at IS NULL'
        );
        return $stmt->execute([':role_id' => $roleId, ':id' => $id]);
    }

    public static function softDelete(int $id): bool
    {
        $stmt = Flight::db()->prepare(
            'UPDATE users SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id AND deleted_at IS NULL'
        );
        return $stmt->execute([':id' => $id]);
    }

    public static function countTrashed(): int
    {
        return (int) Flight::db()->query('SELECT COUNT(*) FROM users WHERE deleted_at IS NOT NULL')->fetchColumn();
    }

    public static function paginateTrashed(int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $offset = ($page - 1) * $perPage;
        $total = self::countTrashed();

        $stmt = Flight::db()->prepare(
            'SELECT u.id, u.name, u.email, u.deleted_at, r.code AS role_code, r.label AS role_label
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.deleted_at IS NOT NULL
             ORDER BY u.deleted_at DESC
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
        $stmt = Flight::db()->prepare(
            'SELECT id, name, email, deleted_at FROM users WHERE id = :id AND deleted_at IS NOT NULL'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function restore(int $id): bool
    {
        $stmt = Flight::db()->prepare(
            'UPDATE users SET deleted_at = NULL, updated_at = CURRENT_TIMESTAMP WHERE id = :id AND deleted_at IS NOT NULL'
        );
        return $stmt->execute([':id' => $id]);
    }

    public static function forceDelete(int $id): bool
    {
        $stmt = Flight::db()->prepare('DELETE FROM users WHERE id = :id AND deleted_at IS NOT NULL');
        return $stmt->execute([':id' => $id]);
    }
}
