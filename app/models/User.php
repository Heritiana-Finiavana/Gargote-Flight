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