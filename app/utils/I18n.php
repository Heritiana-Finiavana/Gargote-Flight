<?php

declare(strict_types=1);

namespace app\utils;

use flight\Engine;

class I18n
{
    private static string $locale = 'fr';
    private static bool $hasUrlPrefix = false;

    private const TRANSLATIONS = [
        'fr' => [
            // Sections sidebar
            'nav.section.navigation' => 'Navigation',
            'nav.section.management' => 'Gestion',
            'nav.section.administration' => 'Administration',
            'nav.section.account' => 'Mon compte',
            // Liens sidebar
            'nav.home' => 'Accueil',
            'nav.plats' => 'Plats & Menu',
            'nav.categories' => 'Catégories',
            'nav.orders' => 'Commandes',
            'nav.stocks' => 'Stocks',
            'nav.customers' => 'Clients',
            'nav.users' => 'Utilisateurs',
            'nav.audit' => 'Journal d\'audit',
            'nav.profile' => 'Mon profil',
            'nav.settings' => 'Paramètres',
            'nav.logout' => 'Déconnexion',
            'nav.login' => 'Connexion',
            'nav.register' => 'Inscription',
            // Titres principaux
            'title.home' => 'Gestion quotidienne de la gargote',
            'title.home_visitor' => 'Bienvenue à la Gargote',
            'title.plats' => 'Plats & Menu',
            'title.categories' => 'Catégories de plats',
            'title.orders' => 'Commandes',
            'title.stocks' => 'Gestion des Stocks',
            'title.customers' => 'Clients',
            'title.users' => 'Gestion des utilisateurs',
            'title.audit' => 'Journal d\'audit',
            'title.profile' => 'Mon profil',
            'title.settings' => 'Paramètres de l\'interface',
        ],
        'en' => [
            // Sidebar sections
            'nav.section.navigation' => 'Navigation',
            'nav.section.management' => 'Management',
            'nav.section.administration' => 'Administration',
            'nav.section.account' => 'My Account',
            // Sidebar links
            'nav.home' => 'Home',
            'nav.plats' => 'Dishes & Menu',
            'nav.categories' => 'Categories',
            'nav.orders' => 'Orders',
            'nav.stocks' => 'Stocks',
            'nav.customers' => 'Customers',
            'nav.users' => 'Users',
            'nav.audit' => 'Audit Log',
            'nav.profile' => 'My Profile',
            'nav.settings' => 'Settings',
            'nav.logout' => 'Logout',
            'nav.login' => 'Login',
            'nav.register' => 'Register',
            // Main titles
            'title.home' => 'Daily Gargote Management',
            'title.home_visitor' => 'Welcome to Gargote',
            'title.plats' => 'Dishes & Menu',
            'title.categories' => 'Dish Categories',
            'title.orders' => 'Orders',
            'title.stocks' => 'Stock Management',
            'title.customers' => 'Customers',
            'title.users' => 'User Management',
            'title.audit' => 'Audit Log',
            'title.profile' => 'My Profile',
            'title.settings' => 'Interface Settings',
        ],
    ];

    /**
     * Détecte le préfixe /fr ou /en dans l'URL, définit la langue et nettoie l'URL pour le routeur FlightPHP.
     */
    public static function detectFromRequest(Engine $app): void
    {
        $request = $app->request();
        $rawUrl = $request->url ?: '/';
        $parts = explode('?', $rawUrl, 2);
        $path = $parts[0];
        $query = isset($parts[1]) ? '?' . $parts[1] : '';

        if (preg_match('#^/(fr|en)(/.*)?$#', $path, $matches)) {
            self::$locale = $matches[1];
            self::$hasUrlPrefix = true;
            $_SESSION['lang'] = self::$locale;

            $cleanPath = $matches[2] ?? '/';
            if ($cleanPath === '') {
                $cleanPath = '/';
            }
            $request->url = $cleanPath . $query;
            $_SERVER['REQUEST_URI'] = $cleanPath . $query;
            return;
        }

        $sessionLang = $_SESSION['user_settings']['language'] ?? ($_SESSION['lang'] ?? 'fr');
        self::$locale = in_array($sessionLang, ['fr', 'en'], true) ? $sessionLang : 'fr';
    }

    public static function locale(): string
    {
        return self::$locale;
    }

    public static function setLocale(string $lang): void
    {
        if (in_array($lang, ['fr', 'en'], true)) {
            self::$locale = $lang;
            $_SESSION['lang'] = $lang;
        }
    }

    public static function t(string $key, ?string $fallback = null): string
    {
        return self::TRANSLATIONS[self::$locale][$key]
            ?? self::TRANSLATIONS['fr'][$key]
            ?? ($fallback ?? $key);
    }

    /**
     * Construit une URL préfixée par la langue courante (/fr/... ou /en/...).
     */
    public static function url(string $path): string
    {
        $clean = '/' . ltrim($path, '/');
        if ($clean === '/') {
            return '/' . self::$locale . '/';
        }
        return '/' . self::$locale . $clean;
    }
}
