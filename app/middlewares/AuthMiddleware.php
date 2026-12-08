<?php

declare(strict_types=1);

namespace app\middlewares;

use Flight;

class AuthMiddleware
{
    public static function requireAuth(): bool
    {
        if (empty($_SESSION['user']['id'])) {
            $_SESSION['flash_error'] = 'Veuillez vous connecter pour accéder à cette page.';
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'message' => $_SESSION['flash_error'],
            ];
            Flight::redirect('/login');
            Flight::response()->send();
            exit;
        }

        return true;
    }

    public static function requireRole(array $allowedRoles): bool
    {
        self::requireAuth();

        $currentRole = $_SESSION['user']['role_code'] ?? ($_SESSION['user']['role'] ?? '');

        if (!in_array($currentRole, $allowedRoles, true)) {
            Flight::forbidden();
            Flight::response()->send();
            exit;
        }

        return true;
    }
}
