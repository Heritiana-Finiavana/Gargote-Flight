<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;

class UserPreference
{
    public const SUPPORTED_LANGUAGES = ['fr', 'en'];

    public static function defaults(): array
    {
        return [
            'language' => 'fr',
            'notifications_enabled' => true,
            'compact_mode' => false,
            'confirm_actions' => true,
        ];
    }

    /**
     * Retourne les préférences d'un utilisateur depuis la base ou les valeurs par défaut.
     */
    public static function forUser(int $userId): array
    {
        $stmt = Flight::db()->prepare(
            'SELECT language, notifications_enabled, compact_mode, confirm_actions
             FROM user_preferences
             WHERE user_id = :user_id
             LIMIT 1'
        );
        $stmt->execute([':user_id' => $userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return self::defaults();
        }

        $lang = in_array($row['language'], self::SUPPORTED_LANGUAGES, true) ? $row['language'] : 'fr';

        return [
            'language' => $lang,
            'notifications_enabled' => (bool) $row['notifications_enabled'],
            'compact_mode' => (bool) $row['compact_mode'],
            'confirm_actions' => (bool) $row['confirm_actions'],
        ];
    }

    /**
     * Enregistre ou met à jour les préférences d'un utilisateur côté serveur.
     */
    public static function upsert(int $userId, array $prefs): void
    {
        $lang = in_array($prefs['language'] ?? 'fr', self::SUPPORTED_LANGUAGES, true)
            ? (string) $prefs['language']
            : 'fr';

        $stmt = Flight::db()->prepare(
            'INSERT INTO user_preferences (user_id, language, notifications_enabled, compact_mode, confirm_actions, updated_at)
             VALUES (:user_id, :language, :notifications_enabled, :compact_mode, :confirm_actions, CURRENT_TIMESTAMP)
             ON CONFLICT(user_id) DO UPDATE SET
                language = excluded.language,
                notifications_enabled = excluded.notifications_enabled,
                compact_mode = excluded.compact_mode,
                confirm_actions = excluded.confirm_actions,
                updated_at = CURRENT_TIMESTAMP'
        );

        $stmt->execute([
            ':user_id' => $userId,
            ':language' => $lang,
            ':notifications_enabled' => !empty($prefs['notifications_enabled']) ? 1 : 0,
            ':compact_mode' => !empty($prefs['compact_mode']) ? 1 : 0,
            ':confirm_actions' => !empty($prefs['confirm_actions']) ? 1 : 0,
        ]);
    }
}
