<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;

class EmailVerification
{
    public static function createToken(
        int $userId,
        int $ttlSeconds = 3600
    ): string {
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', time() + max(60, $ttlSeconds));

        $stmt = Flight::db()->prepare(
            'INSERT INTO email_verifications (user_id, token, expires_at)
             VALUES (:user_id, :token, :expires_at)'
        );

        $stmt->execute([
            ':user_id' => $userId,
            ':token' => $token,
            ':expires_at' => $expiresAt,
        ]);

        return $token;
    }

    public static function findValidToken(string $token): ?array
    {
        $stmt = Flight::db()->prepare(
            'SELECT id, user_id, token, expires_at, used_at
             FROM email_verifications
             WHERE token = :token
               AND used_at IS NULL
               AND expires_at >= :now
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
     * Retourne le dernier jeton encore valide pour un utilisateur.
     */
    public static function findValidTokenForUser(int $userId): ?array
    {
        $stmt = Flight::db()->prepare(
            'SELECT token
             FROM email_verifications
             WHERE user_id = :user_id
               AND used_at IS NULL
               AND expires_at >= :now
             ORDER BY id DESC
             LIMIT 1'
        );

        $stmt->execute([
            ':user_id' => $userId,
            ':now' => date('Y-m-d H:i:s'),
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public static function markAsUsed(int $id): bool
    {
        $stmt = Flight::db()->prepare(
            'UPDATE email_verifications
             SET used_at = CURRENT_TIMESTAMP
             WHERE id = :id
               AND used_at IS NULL
               AND expires_at >= :now'
        );

        $stmt->execute([
            ':id' => $id,
            ':now' => date('Y-m-d H:i:s'),
        ]);

        return $stmt->rowCount() > 0;
    }
}
