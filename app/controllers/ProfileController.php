<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\User;
use app\models\UserPreference;
use app\utils\AuditLogger;
use app\utils\Csrf;
use app\utils\I18n;
use app\utils\Validator;
use Flight;

class ProfileController
{
    private static function currentUserId(): ?int
    {
        return isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;
    }

    /**
     * Affiche la page de profil utilisateur.
     */
    public static function index(): void
    {
        $userId = self::currentUserId();
        $user = $userId ? User::find($userId) : null;

        Flight::render('profile/index', [
            'user' => $user,
            'profileErrors' => [],
            'passwordErrors' => [],
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Mon profil — GargoteApp']);
    }

    /**
     * Met à jour le nom et l'email de l'utilisateur connecté.
     */
    public static function updateProfile(): void
    {
        if (!Csrf::verifyOrRedirect('/profile')) {
            return;
        }

        $userId = self::currentUserId();
        $user = $userId ? User::find($userId) : null;
        if (!$user) {
            $_SESSION['flash_error'] = 'Vous devez être connecté pour modifier votre profil.';
            Flight::redirect('/profile');
            return;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));

        $validator = (new Validator())
            ->required('name', $name, 'Nom complet')
            ->lengthBetween('name', $name, 2, 100, 'Nom complet')
            ->required('email', $email, 'Adresse email')
            ->email('email', $email, 'Adresse email');

        if (!$validator->fails() && User::emailExists($email, $userId)) {
            $validator->addError('email', 'Cette adresse email est déjà utilisée.');
        }

        if ($validator->fails()) {
            $user['name'] = $name;
            $user['email'] = $email;
            Flight::render('profile/index', [
                'user' => $user,
                'profileErrors' => $validator->errors(),
                'passwordErrors' => [],
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Mon profil — GargoteApp']);
            return;
        }

        User::updateProfile($userId, $name, $email);
        AuditLogger::log('UPDATE_PROFILE', 'user', $userId, "Mise à jour du profil ({$email})", $userId);
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['email'] = $email;
        $_SESSION['flash_success'] = 'Profil mis à jour avec succès.';
        Flight::redirect('/profile');
    }

    /**
     * Met à jour le mot de passe de l'utilisateur connecté.
     */
    public static function updatePassword(): void
    {
        if (!Csrf::verifyOrRedirect('/profile')) {
            return;
        }

        $userId = self::currentUserId();
        $user = $userId ? User::find($userId) : null;
        if (!$user) {
            $_SESSION['flash_error'] = 'Vous devez être connecté pour modifier votre mot de passe.';
            Flight::redirect('/profile');
            return;
        }

        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        $validator = (new Validator())
            ->required('current_password', $currentPassword, 'Mot de passe actuel')
            ->required('new_password', $newPassword, 'Nouveau mot de passe')
            ->lengthBetween('new_password', $newPassword, 6, 100, 'Nouveau mot de passe')
            ->required('confirm_password', $confirmPassword, 'Confirmation');

        if (!$validator->fails() && !User::verifyPassword($currentPassword, (string) $user['password'])) {
            $validator->addError('current_password', 'Le mot de passe actuel est incorrect.');
        }
        if (!$validator->fails() && $newPassword !== $confirmPassword) {
            $validator->addError('confirm_password', 'Les deux mots de passe ne correspondent pas.');
        }

        if ($validator->fails()) {
            Flight::render('profile/index', [
                'user' => $user,
                'profileErrors' => [],
                'passwordErrors' => $validator->errors(),
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Mon profil — GargoteApp']);
            return;
        }

        User::updatePassword($userId, $newPassword);
        AuditLogger::log('UPDATE_PASSWORD', 'user', $userId, 'Changement de mot de passe depuis le profil', $userId);
        $_SESSION['flash_success'] = 'Mot de passe modifié avec succès.';
        Flight::redirect('/profile');
    }

    /**
     * Affiche la page des paramètres utilisateur.
     */
    public static function settings(): void
    {
        $userId = self::currentUserId();
        $settings = $userId
            ? UserPreference::forUser($userId)
            : ($_SESSION['user_settings'] ?? UserPreference::defaults());

        $_SESSION['user_settings'] = $settings;

        Flight::render('profile/settings', ['settings' => $settings], 'content');
        Flight::render('layouts/main', ['title' => I18n::t('title.settings') . ' — GargoteApp']);
    }

    /**
     * Enregistre les paramètres utilisateur côté serveur (base de données + session).
     */
    public static function updateSettings(): void
    {
        if (!Csrf::verifyOrRedirect(I18n::url('/settings'))) {
            return;
        }

        $language = trim((string) ($_POST['language'] ?? 'fr'));
        if (!in_array($language, UserPreference::SUPPORTED_LANGUAGES, true)) {
            $language = 'fr';
        }

        $prefs = [
            'language' => $language,
            'notifications_enabled' => isset($_POST['notifications_enabled']),
            'compact_mode' => isset($_POST['compact_mode']),
            'confirm_actions' => isset($_POST['confirm_actions']),
        ];

        $userId = self::currentUserId();
        if ($userId) {
            UserPreference::upsert($userId, $prefs);
            AuditLogger::log('UPDATE_PREFERENCES', 'user', $userId, "Préférences enregistrées (langue={$language}, notifications=" . ($prefs['notifications_enabled'] ? '1' : '0') . ")", $userId);
        }

        $_SESSION['user_settings'] = $prefs;
        I18n::setLocale($language);

        $_SESSION['flash_success'] = $language === 'en' ? 'Preferences saved.' : 'Préférences enregistrées.';
        Flight::redirect(I18n::url('/settings'));
    }
}
