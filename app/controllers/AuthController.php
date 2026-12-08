<?php

namespace app\controllers;

use app\models\User;
use app\models\UserModel;
use app\utils\AuditLogger;
use Flight;

class AuthController
{


    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function setFlashMessage(string $type, string $message): void
    {
        $_SESSION['flash_message'] = [
            'type' => $type,
            'message' => $message
        ];
        if ($type === 'error') {
            $_SESSION['flash_error'] = $message;
        } else {
            $_SESSION['flash_success'] = $message;
        }
    }

    public function showLoginForm(): void
    {
        Flight::render('auth/login', [
            'flash_message' => $_SESSION['flash_message'] ?? null
        ]);
        unset($_SESSION['flash_message']);
    }

    public function login(): void
    {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $this->setFlashMessage('error', 'Email et mot de passe requis.');
            Flight::redirect('/login');
            return;
        }

        $user = $this->userModel->findUserByEmail($email);

        if (!$user || !User::verifyPassword($password, (string) $user['password'])) {
            $this->setFlashMessage('error', 'Email ou mot de passe incorrect.');
            Flight::redirect('/login');
            return;
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role_code'],
            'role_code' => $user['role_code'],
            'role_label' => $user['role_label']
        ];

        AuditLogger::log('LOGIN', 'user', (int) $user['id'], 'Connexion réussie', (int) $user['id']);
        $_SESSION['flash_success'] = 'Bienvenue, ' . $user['name'] . '.';
        Flight::redirect('/');
    }

    public function logout(): void
    {
        $userId = isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;
        if ($userId) {
            AuditLogger::log('LOGOUT', 'user', $userId, 'Déconnexion', $userId);
        }
        unset($_SESSION['user']);
        session_regenerate_id(true);

        $this->setFlashMessage('success', 'Vous avez été déconnecté avec succès.');
        Flight::redirect('/login');
    }
}
