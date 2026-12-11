<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\User;
use app\models\EmailVerification;
use app\models\UserModel;
use app\models\UserPreference;
use app\utils\AuditLogger;
use app\utils\Csrf;
use app\utils\I18n;
use app\utils\Validator;
use Flight;

class AuthController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function showLoginForm(): void
    {
        Flight::render('auth/login', [
            'email' => '',
            'errors' => [],
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Connexion — GargoteApp']);
    }

    public function login(): void
    {
        if (!Csrf::verifyOrRedirect('/login')) {
            return;
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $validator = (new Validator())
            ->required('email', $email, 'Adresse email')
            ->email('email', $email, 'Adresse email')
            ->required('password', $password, 'Mot de passe');

        if ($validator->fails()) {
            Flight::render('auth/login', [
                'email' => $email,
                'errors' => $validator->errors(),
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Connexion — GargoteApp']);
            return;
        }

        $user = $this->userModel->findUserByEmail($email);

        if (!$user || !User::verifyPassword($password, (string) $user['password'])) {
            AuditLogger::log(
                'LOGIN_FAILED',
                'user',
                $user ? (int) $user['id'] : null,
                "Tentative de connexion échouée pour {$email}",
                $user ? (int) $user['id'] : null
            );
            Flight::render('auth/login', [
                'email' => $email,
                'errors' => ['password' => 'Adresse email ou mot de passe incorrect.'],
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Connexion — GargoteApp']);
            return;
        }

        if (empty($user['email_verified_at'])) {
            $verification = EmailVerification::findValidTokenForUser(
                (int) $user['id']
            );

            $token = $verification['token']
                ?? EmailVerification::createToken((int) $user['id']);

            Flight::render('auth/login', [
                'email' => $email,
                'errors' => [
                    'email' => 'Vérifiez votre adresse email avant de vous connecter.',
                ],
                'verificationLink' => '/verify-email/' . $token,
            ], 'content');

            Flight::render('layouts/main', [
                'title' => 'Connexion — GargoteApp',
            ]);

            return;
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role_code'],
            'role_code' => $user['role_code'],
            'role_label' => $user['role_label'],
        ];

        $prefs = UserPreference::forUser((int) $user['id']);
        $_SESSION['user_settings'] = $prefs;
        I18n::setLocale($prefs['language']);

        AuditLogger::log('LOGIN', 'user', (int) $user['id'], 'Connexion réussie', (int) $user['id']);
        $_SESSION['flash_success'] = $prefs['language'] === 'en'
            ? 'Welcome, ' . $user['name'] . '.'
            : 'Bienvenue, ' . $user['name'] . '.';
        Flight::redirect(I18n::url('/'));
    }

    public function logout(): void
    {
        $userId = isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;
        if ($userId) {
            AuditLogger::log('LOGOUT', 'user', $userId, 'Déconnexion', $userId);
        }
        unset($_SESSION['user'], $_SESSION['user_settings']);
        session_regenerate_id(true);

        $_SESSION['flash_success'] = 'Vous avez été déconnecté avec succès.';
        Flight::redirect('/login');
    }
}
