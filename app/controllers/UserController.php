<?php

namespace app\controllers;

use app\models\UserModel;
use Flight;
use Flight\Response;


class UserController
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

    public function showRegisterForm(): void
    {
        Flight::render('users/add-form', [
            'flash_message' => $_SESSION['flash_message'] ?? null
        ]);
        unset($_SESSION['flash_message']);
    }

    public function register(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';

        if (empty($name) || empty($email) || empty($password) || empty($passwordConfirm)) {
            $this->setFlashMessage('error', 'All fields are required.');
            Flight::redirect('/users/register');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlashMessage('error', 'Invalid email format.');
            Flight::redirect('/users/register');
            return;
        }

        if ($password !== $passwordConfirm) {
            $this->setFlashMessage('error', 'Passwords do not match.');
            Flight::redirect('/users/register');
            return;
        }

        $existingUser = $this->userModel->findUserByEmail($email);

        if ($existingUser) {
            $this->setFlashMessage('error', 'Email is already registered.');
            Flight::redirect('/users/register');
            return;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $userId = $this->userModel->createUser($name, $email, $passwordHash);

        if (!$userId) {
            $this->setFlashMessage('error', 'Registration failed. Please try again.');
            Flight::redirect('/users/register');
            return;
        }

        $this->setFlashMessage('success', 'Inscription réussie. Vous pouvez maintenant vous connecter.');
        Flight::redirect('/login');
    }
}