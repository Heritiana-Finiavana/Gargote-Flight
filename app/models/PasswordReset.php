<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;

class PasswordReset
{
    /**
     * Crée un jeton de réinitialisation valide pendant 1 heure.
     */
    public static function createToken(string $email): string
    {
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', time() + 3600);

        $stmt = Flight::db()->prepare(
            'INSERT INTO password_resets (email, token, expires_at) VALUES (:email, :token, :expires_at)'
        );
        $stmt->execute([
            ':email' => strtolower(trim($email)),
            ':token' => $token,
            ':expires_at' => $expiresAt,
        ]);

        return $token;
    }

    /**
     * Retourne un enregistrement de réinitialisation valide (non expiré et non utilisé).
     */
    public static function findValidToken(string $token): ?array
    {
        $stmt = Flight::db()->prepare(
            'SELECT id, email, token, expires_at, used_at
             FROM password_resets
             WHERE token = :token AND used_at IS NULL AND expires_at >= :now
             LIMIT 1'
        );
        $stmt->execute([
            ':token' => trim($token),
            ':now' => date('Y-m-d H:i:s'),
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Marque un jeton comme utilisé.
     */
    public static function markAsUsed(int $id): bool
    {
        $stmt = Flight::db()->prepare(
            'UPDATE password_resets SET used_at = CURRENT_TIMESTAMP WHERE id = :id'
        );
        return $stmt->execute([':id' => $id]);
    }
}
