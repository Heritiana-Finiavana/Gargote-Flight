<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\EmailVerification;
use app\models\User;
use app\utils\AuditLogger;
use Flight;

class EmailVerificationController
{
    public static function verify(string $token): void
    {
        $verification = EmailVerification::findValidToken($token);

        if (!$verification) {
            self::renderResult(
                'invalid',
                'Ce lien de vérification est invalide, expiré ou déjà utilisé.'
            );
            return;
        }

        $userId = (int) $verification['user_id'];
        $user = User::find($userId);

        if (!$user) {
            self::renderResult(
                'invalid',
                'Le compte associé à ce lien est introuvable.'
            );
            return;
        }

        if (!empty($user['email_verified_at'])) {
            EmailVerification::markAsUsed((int) $verification['id']);

            self::renderResult(
                'verified',
                'Cette adresse email est déjà vérifiée.'
            );
            return;
        }

        $db = Flight::db();
        $db->beginTransaction();

        try {
            $tokenUsed = EmailVerification::markAsUsed(
                (int) $verification['id']
            );

            $emailVerified = User::markEmailAsVerified($userId);

            if (!$tokenUsed || !$emailVerified) {
                throw new \RuntimeException('Verification could not be completed.');
            }

            $db->commit();
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            self::renderResult(
                'error',
                'La vérification n’a pas pu être terminée. Réessayez.'
            );
            return;
        }

        AuditLogger::log(
            'VERIFY_EMAIL',
            'user',
            $userId,
            'Adresse email vérifiée',
            $userId
        );

        self::renderResult(
            'verified',
            'Votre adresse email est maintenant vérifiée.'
        );
    }

    private static function renderResult(
        string $status,
        string $message
    ): void {
        Flight::render('auth/verify_email', [
            'status' => $status,
            'message' => $message,
            'verificationLink' => null,
        ], 'content');

        Flight::render('layouts/main', [
            'title' => 'Vérification de l’email — GargoteApp',
        ]);
    }
}