<?php

declare(strict_types=1);

namespace app\utils;

use Flight;

class Csrf
{
    /**
     * Retourne le jeton CSRF courant ou en génère un nouveau.
     */
    public static function token(): string
    {
        if (session_status() === PHP_SESSION_NONE && php_sapi_name() !== 'cli') {
            session_start();
        }
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION['_csrf_token'];
    }

    /**
     * Génère le champ HTML caché pour les formulaires.
     */
    public static function field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . htmlspecialchars(self::token()) . '">';
    }

    /**
     * Vérifie le jeton CSRF et régénère un nouveau jeton (anti-double soumission / anti-rejeu).
     */
    public static function verify(?string $submittedToken): bool
    {
        $sessionToken = $_SESSION['_csrf_token'] ?? '';
        if ($sessionToken === '' || $submittedToken === null || $submittedToken === '') {
            return false;
        }
        $valid = hash_equals($sessionToken, $submittedToken);
        if ($valid) {
            // Rotation du jeton après soumission valide pour empêcher les doubles envois serveur
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $valid;
    }

    /**
     * Vérifie le jeton et redirige avec un message flash en cas d'échec.
     */
    public static function verifyOrRedirect(string $redirectTo = '/'): bool
    {
        $token = $_POST['_csrf_token'] ?? null;
        if (!self::verify(is_string($token) ? $token : null)) {
            $_SESSION['flash_error'] = 'Requête invalide ou déjà soumise. Veuillez réessayer.';
            Flight::redirect($redirectTo);
            return false;
        }
        return true;
    }
}
