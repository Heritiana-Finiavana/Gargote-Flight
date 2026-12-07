<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\User;
use app\utils\AuditLogger;
use app\utils\Csrf;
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
        $settings = $_SESSION['user_settings'] ?? [
            'per_page' => 10,
            'compact_mode' => false,
            'confirm_actions' => true,
        ];

        Flight::render('profile/settings', ['settings' => $settings], 'content');
        Flight::render('layouts/main', ['title' => 'Paramètres — GargoteApp']);
    }

    /**
     * Enregistre les paramètres utilisateur en session.
     */
    public static function updateSettings(): void
    {
        if (!Csrf::verifyOrRedirect('/settings')) {
            return;
        }

        $perPage = (int) ($_POST['per_page'] ?? 10);
        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 10;
        }

        $_SESSION['user_settings'] = [
            'per_page' => $perPage,
            'compact_mode' => isset($_POST['compact_mode']),
            'confirm_actions' => isset($_POST['confirm_actions']),
        ];

        $_SESSION['flash_success'] = 'Préférences enregistrées.';
        Flight::redirect('/settings');
    }
}
