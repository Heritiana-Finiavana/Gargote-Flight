<?php

declare(strict_types=1);

namespace app\utils;

use Flight;

class AuditLogger
{
    /**
     * Enregistre une action dans la table audit_logs.
     */
    public static function log(
        string $action,
        string $entityType,
        ?int $entityId = null,
        ?string $details = null,
        ?int $userId = null
    ): void {
        $resolvedUserId = $userId ?? (isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null);
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;

        try {
            $stmt = Flight::db()->prepare(
                'INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details, ip_address)
                 VALUES (:user_id, :action, :entity_type, :entity_id, :details, :ip_address)'
            );
            $stmt->execute([
                ':user_id' => $resolvedUserId,
                ':action' => strtoupper(trim($action)),
                ':entity_type' => strtolower(trim($entityType)),
                ':entity_id' => $entityId,
                ':details' => $details,
                ':ip_address' => $ip,
            ]);
        } catch (\Throwable $e) {
            // Ne pas bloquer l'action métier si le log échoue
        }
    }
}
