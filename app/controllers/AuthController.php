<?php

namespace app\controllers;

use app\models\UserModel;
use Flight;
use Flight\Response;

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
            $this->setFlashMessage('error', 'Email and password are required.');
            Flight::redirect('/auth/login');
            return;
        }

        $user = $this->userModel->findUserByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->setFlashMessage('error', 'Invalid email or password.');
            Flight::redirect('/auth/login');
            return;
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role_code' => $user['role_code'],
            'role_label' => $user['role_label']
        ];

        Flight::redirect('/home');
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);

        $this->setFlashMessage('success', 'You have been logged out successfully.');
        Flight::redirect('/auth/login');
    }
}
