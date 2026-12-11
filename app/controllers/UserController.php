<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\EmailVerification;
use app\models\UserModel;
use app\utils\AuditLogger;
use app\utils\Csrf;
use app\utils\Validator;
use Flight;

class UserController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function showRegisterForm(): void
    {
        Flight::render('users/add-form', [
            'form' => [
                'name' => '',
                'email' => '',
            ],
            'errors' => [],
        ], 'content');

        Flight::render('layouts/main', [
            'title' => 'Inscription — GargoteApp',
        ]);
    }

    public function register(): void
    {
        if (!Csrf::verifyOrRedirect('/register')) {
            return;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

        $validator = (new Validator())
            ->required('name', $name, 'Nom complet')
            ->lengthBetween('name', $name, 2, 100, 'Nom complet')
            ->required('email', $email, 'Adresse email')
            ->email('email', $email, 'Adresse email')
            ->required('password', $password, 'Mot de passe')
            ->lengthBetween('password', $password, 6, 100, 'Mot de passe')
            ->required('password_confirm', $passwordConfirm, 'Confirmation');

        if (!$validator->fails() && $password !== $passwordConfirm) {
            $validator->addError(
                'password_confirm',
                'Les deux mots de passe ne correspondent pas.'
            );
        }

        if (!$validator->fails() && $this->userModel->findUserByEmail($email)) {
            $validator->addError(
                'email',
                'Cette adresse email est déjà utilisée.'
            );
        }

        if ($validator->fails()) {
            Flight::render('users/add-form', [
                'form' => [
                    'name' => $name,
                    'email' => $email,
                ],
                'errors' => $validator->errors(),
            ], 'content');

            Flight::render('layouts/main', [
                'title' => 'Inscription — GargoteApp',
            ]);

            return;
        }

        $db = Flight::db();
        $db->beginTransaction();

        try {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $userId = $this->userModel->createUser(
                $name,
                $email,
                $passwordHash
            );

            $token = EmailVerification::createToken($userId);
            $db->commit();
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            Flight::render('users/add-form', [
                'form' => [
                    'name' => $name,
                    'email' => $email,
                ],
                'errors' => [
                    'email' => 'Une erreur est survenue pendant la création du compte.',
                ],
            ], 'content');

            Flight::render('layouts/main', [
                'title' => 'Inscription — GargoteApp',
            ]);

            return;
        }

        AuditLogger::log(
            'REGISTER',
            'user',
            $userId,
            "Inscription de {$email}",
            $userId
        );

        Flight::render('auth/verify_email', [
            'status' => 'pending',
            'message' => 'Compte créé. Utilisez le lien ci-dessous pour la vérification de votre adresse email.',
            'verificationLink' => '/verify-email/' . $token,
        ], 'content');

        Flight::render('layouts/main', [
            'title' => 'Vérification de l’email — GargoteApp',
        ]);
    }
}