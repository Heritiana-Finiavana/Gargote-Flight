<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\PasswordReset;
use app\models\User;
use app\utils\AuditLogger;
use app\utils\Csrf;
use app\utils\Validator;
use Flight;

class PasswordResetController
{
    /**
     * Affiche le formulaire de demande de réinitialisation.
     */
    public static function forgotForm(): void
    {
        Flight::render('auth/forgot_password', [
            'email' => '',
            'errors' => [],
            'resetLink' => null,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Mot de passe oublié — GargoteApp']);
    }

    /**
     * Traite la demande et génère un jeton de réinitialisation.
     */
    public static function sendResetLink(): void
    {
        if (!Csrf::verifyOrRedirect('/forgot-password')) {
            return;
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        $validator = (new Validator())
            ->required('email', $email, 'Adresse email')
            ->email('email', $email, 'Adresse email');

        if ($validator->fails()) {
            Flight::render('auth/forgot_password', [
                'email' => $email,
                'errors' => $validator->errors(),
                'resetLink' => null,
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Mot de passe oublié — GargoteApp']);
            return;
        }

        $user = User::findByEmail($email);
        if (!$user) {
            $validator->addError('email', 'Aucun compte n\'est rattaché à cette adresse email.');
            Flight::render('auth/forgot_password', [
                'email' => $email,
                'errors' => $validator->errors(),
                'resetLink' => null,
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Mot de passe oublié — GargoteApp']);
            return;
        }

        $appConfig = Flight::get('config') ?? [];
        $maxPerDay = max(1, (int) ($appConfig['password_reset']['max_requests_per_day'] ?? 2));
        $ttlSeconds = max(60, (int) ($appConfig['password_reset']['token_ttl_seconds'] ?? 3600));

        $todayCount = PasswordReset::countTodayByEmail($email);
        if ($todayCount >= $maxPerDay) {
            $validator->addError('email', "Limite quotidienne atteinte : maximum {$maxPerDay} demande(s) de réinitialisation par jour.");
            Flight::render('auth/forgot_password', [
                'email' => $email,
                'errors' => $validator->errors(),
                'resetLink' => null,
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Mot de passe oublié — GargoteApp']);
            return;
        }

        $token = PasswordReset::createToken($email, $ttlSeconds);
        $resetLink = '/reset-password/' . $token;
        AuditLogger::log('REQUEST_RESET', 'user', (int) $user['id'], "Demande de réinitialisation pour {$email}", (int) $user['id']);

        $remaining = $maxPerDay - ($todayCount + 1);
        $_SESSION['flash_success'] = "Un lien de réinitialisation a été généré. Demandes restantes aujourd'hui : {$remaining}/{$maxPerDay}.";

        Flight::render('auth/forgot_password', [
            'email' => '',
            'errors' => [],
            'resetLink' => $resetLink,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Mot de passe oublié — GargoteApp']);
    }

    /**
     * Affiche le formulaire de nouveau mot de passe si le jeton est valide.
     */
    public static function resetForm(string $token): void
    {
        $record = PasswordReset::findValidToken($token);

        Flight::render('auth/reset_password', [
            'token' => $token,
            'isValid' => $record !== null,
            'errors' => [],
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Réinitialiser le mot de passe — GargoteApp']);
    }

    /**
     * Enregistre le nouveau mot de passe et invalide le jeton.
     */
    public static function resetPassword(string $token): void
    {
        if (!Csrf::verifyOrRedirect('/reset-password/' . urlencode($token))) {
            return;
        }

        $record = PasswordReset::findValidToken($token);
        if (!$record) {
            $_SESSION['flash_error'] = 'Ce lien de réinitialisation est invalide ou expiré.';
            Flight::redirect('/forgot-password');
            return;
        }

        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');

        $validator = (new Validator())
            ->required('password', $password, 'Nouveau mot de passe')
            ->lengthBetween('password', $password, 6, 100, 'Nouveau mot de passe')
            ->required('confirm_password', $confirm, 'Confirmation');

        if (!$validator->fails() && $password !== $confirm) {
            $validator->addError('confirm_password', 'Les deux mots de passe ne correspondent pas.');
        }

        if ($validator->fails()) {
            Flight::render('auth/reset_password', [
                'token' => $token,
                'isValid' => true,
                'errors' => $validator->errors(),
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Réinitialiser le mot de passe — GargoteApp']);
            return;
        }

        $user = User::findByEmail((string) $record['email']);
        if (!$user) {
            $_SESSION['flash_error'] = 'Compte utilisateur introuvable.';
            Flight::redirect('/forgot-password');
            return;
        }

        User::updatePassword((int) $user['id'], $password);
        PasswordReset::markAsUsed((int) $record['id']);
        AuditLogger::log('RESET_PASSWORD', 'user', (int) $user['id'], 'Réinitialisation du mot de passe par jeton', (int) $user['id']);

        $_SESSION['flash_success'] = 'Votre mot de passe a été réinitialisé. Vous pouvez maintenant vous connecter.';
        Flight::redirect('/login');
    }
}
