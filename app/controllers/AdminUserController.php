<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\RoleModel;
use app\models\User;
use app\utils\AuditLogger;
use app\utils\Csrf;
use app\utils\Validator;
use Flight;

class AdminUserController
{
    private static function currentAdminId(): int
    {
        return (int) ($_SESSION['user']['id'] ?? 0);
    }

    public static function index(): void
    {
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'role_id' => trim((string) ($_GET['role_id'] ?? '')),
            'sort' => trim((string) ($_GET['sort'] ?? 'name')),
            'dir' => strtoupper(trim((string) ($_GET['dir'] ?? 'ASC'))) === 'DESC' ? 'DESC' : 'ASC',
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) ($_GET['per_page'] ?? 10);
        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 10;
        }

        $result = User::paginate($filters, $page, $perPage);
        $roles = RoleModel::all();

        Flight::render('admin/users/index', [
            'users' => $result['items'],
            'pagination' => $result,
            'roles' => $roles,
            'filters' => $filters,
            'trashedCount' => User::countTrashed(),
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Gestion des utilisateurs — GargoteApp']);
    }

    public static function createForm(): void
    {
        Flight::render('admin/users/form', [
            'user' => ['name' => '', 'email' => '', 'role_id' => '1'],
            'roles' => RoleModel::all(),
            'errors' => [],
            'isEdit' => false,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Nouvel utilisateur — GargoteApp']);
    }

    public static function store(): void
    {
        if (!Csrf::verifyOrRedirect('/admin/users/create')) {
            return;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $roleId = trim((string) ($_POST['role_id'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $validator = (new Validator())
            ->required('name', $name, 'Nom complet')
            ->lengthBetween('name', $name, 2, 100, 'Nom complet')
            ->required('email', $email, 'Adresse email')
            ->email('email', $email, 'Adresse email')
            ->required('role_id', $roleId, 'Rôle')
            ->required('password', $password, 'Mot de passe')
            ->lengthBetween('password', $password, 6, 100, 'Mot de passe');

        $role = ($roleId !== '' && ctype_digit($roleId)) ? RoleModel::findById((int) $roleId) : null;
        if (!$validator->fails() && !$role) {
            $validator->addError('role_id', 'Le rôle sélectionné est invalide.');
        }
        if (!$validator->fails() && User::emailExists($email)) {
            $validator->addError('email', 'Cette adresse email est déjà utilisée.');
        }

        if ($validator->fails()) {
            Flight::render('admin/users/form', [
                'user' => ['name' => $name, 'email' => $email, 'role_id' => $roleId],
                'roles' => RoleModel::all(),
                'errors' => $validator->errors(),
                'isEdit' => false,
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Nouvel utilisateur — GargoteApp']);
            return;
        }

        $newId = User::createByAdmin([
            'name' => $name,
            'email' => $email,
            'role_id' => (int) $roleId,
            'password' => $password,
        ]);

        AuditLogger::log('CREATE', 'user', $newId, "Création de l'utilisateur « {$name} » ({$email}) avec le rôle {$role['code']}");
        $_SESSION['flash_success'] = "Utilisateur « {$name} » créé avec succès.";
        Flight::redirect('/admin/users');
    }

    public static function editForm(int|string $id): void
    {
        $id = (int) $id;
        $user = User::find($id);
        if (!$user) {
            Flight::notFound();
            return;
        }

        Flight::render('admin/users/form', [
            'user' => $user,
            'roles' => RoleModel::all(),
            'errors' => [],
            'isEdit' => true,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Modifier l\'utilisateur — GargoteApp']);
    }

    public static function update(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/admin/users/' . $id . '/edit')) {
            return;
        }

        $existing = User::find($id);
        if (!$existing) {
            Flight::notFound();
            return;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $roleId = trim((string) ($_POST['role_id'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $validator = (new Validator())
            ->required('name', $name, 'Nom complet')
            ->lengthBetween('name', $name, 2, 100, 'Nom complet')
            ->required('email', $email, 'Adresse email')
            ->email('email', $email, 'Adresse email')
            ->required('role_id', $roleId, 'Rôle');

        if ($password !== '') {
            $validator->lengthBetween('password', $password, 6, 100, 'Nouveau mot de passe');
        }

        $role = ($roleId !== '' && ctype_digit($roleId)) ? RoleModel::findById((int) $roleId) : null;
        if (!$validator->fails() && !$role) {
            $validator->addError('role_id', 'Le rôle sélectionné est invalide.');
        }
        if (!$validator->fails() && User::emailExists($email, $id)) {
            $validator->addError('email', 'Cette adresse email est déjà utilisée.');
        }
        if (!$validator->fails() && $id === self::currentAdminId() && $role['code'] !== 'ADMIN') {
            $validator->addError('role_id', 'Vous ne pouvez pas retirer votre propre rôle ADMIN.');
        }

        if ($validator->fails()) {
            Flight::render('admin/users/form', [
                'user' => ['id' => $id, 'name' => $name, 'email' => $email, 'role_id' => $roleId],
                'roles' => RoleModel::all(),
                'errors' => $validator->errors(),
                'isEdit' => true,
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Modifier l\'utilisateur — GargoteApp']);
            return;
        }

        User::updateByAdmin($id, [
            'name' => $name,
            'email' => $email,
            'role_id' => (int) $roleId,
            'password' => $password,
        ]);

        if ((int) $existing['role_id'] !== (int) $roleId) {
            AuditLogger::log(
                'CHANGE_ROLE',
                'user',
                $id,
                "Changement de rôle pour « {$name} » : {$existing['role_code']} -> {$role['code']}"
            );
        }
        AuditLogger::log('UPDATE', 'user', $id, "Modification de l'utilisateur « {$name} » ({$email})");

        $_SESSION['flash_success'] = "Utilisateur « {$name} » mis à jour.";
        Flight::redirect('/admin/users');
    }

    public static function changeRole(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/admin/users')) {
            return;
        }

        $user = User::find($id);
        if (!$user) {
            Flight::notFound();
            return;
        }

        $roleId = trim((string) ($_POST['role_id'] ?? ''));
        $role = ($roleId !== '' && ctype_digit($roleId)) ? RoleModel::findById((int) $roleId) : null;
        if (!$role) {
            $_SESSION['flash_error'] = 'Le rôle sélectionné est invalide.';
            Flight::redirect('/admin/users');
            return;
        }

        if ($id === self::currentAdminId() && $role['code'] !== 'ADMIN') {
            $_SESSION['flash_error'] = 'Vous ne pouvez pas retirer votre propre rôle ADMIN.';
            Flight::redirect('/admin/users');
            return;
        }

        User::updateRole($id, (int) $roleId);
        AuditLogger::log(
            'CHANGE_ROLE',
            'user',
            $id,
            "Changement de rôle pour « {$user['name']} » : {$user['role_code']} -> {$role['code']}"
        );

        $_SESSION['flash_success'] = "Rôle de « {$user['name']} » modifié vers {$role['label']}.";
        Flight::redirect('/admin/users');
    }

    public static function delete(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/admin/users')) {
            return;
        }

        $user = User::find($id);
        if (!$user) {
            Flight::notFound();
            return;
        }

        if ($id === self::currentAdminId()) {
            $_SESSION['flash_error'] = 'Vous ne pouvez pas supprimer votre propre compte connecté.';
            Flight::redirect('/admin/users');
            return;
        }

        User::softDelete($id);
        AuditLogger::log('DELETE', 'user', $id, "Suppression logique de l'utilisateur « {$user['name']} » ({$user['email']})");
        $_SESSION['flash_success'] = 'Utilisateur déplacé dans la corbeille.';
        Flight::redirect('/admin/users');
    }

    public static function trash(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) ($_GET['per_page'] ?? 10);
        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 10;
        }

        $result = User::paginateTrashed($page, $perPage);
        Flight::render('admin/users/trash', [
            'users' => $result['items'],
            'pagination' => $result,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Corbeille Utilisateurs — GargoteApp']);
    }

    public static function restore(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/admin/users/trash')) {
            return;
        }

        $user = User::findTrashed($id);
        if (!$user) {
            Flight::notFound();
            return;
        }

        User::restore($id);
        AuditLogger::log('RESTORE', 'user', $id, "Restauration de l'utilisateur « {$user['name']} » ({$user['email']})");
        $_SESSION['flash_success'] = 'Utilisateur restauré avec succès.';
        Flight::redirect('/admin/users/trash');
    }

    public static function forceDelete(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/admin/users/trash')) {
            return;
        }

        $user = User::findTrashed($id);
        if (!$user) {
            Flight::notFound();
            return;
        }

        try {
            User::forceDelete($id);
            AuditLogger::log('FORCE_DELETE', 'user', $id, "Suppression définitive de l'utilisateur « {$user['name']} » ({$user['email']})");
            $_SESSION['flash_success'] = 'Utilisateur supprimé définitivement.';
        } catch (\Throwable $e) {
            $_SESSION['flash_error'] = 'Impossible de supprimer définitivement cet utilisateur.';
        }
        Flight::redirect('/admin/users/trash');
    }
}
