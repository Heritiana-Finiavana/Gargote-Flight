<?php

namespace app\middlewares;

use Flight;

class AuthMiddleware
{
    private static function setFlashMessage(string $type, string $message): void
    {
        $_SESSION['flash_message'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    public static function requireAuth(): bool
    {
        if (empty($_SESSION['user']['id'])) {
            self::setFlashMessage('error', 'Veuillez vous connecter pour accéder à cette page.');
            Flight::redirect('/auth/login');
            Flight::response()->send();
            exit;
        }

        return true;
    }

    public static function requireRole(array $allowedRoles): bool
    {
        self::requireAuth();

        $currentRole = $_SESSION['user']['role_code'] ?? '';

        if (!in_array($currentRole, $allowedRoles, true)) {
            Flight::halt(403, 'Accès interdit : droits insuffisants.');
        }

        return true;
    }
}