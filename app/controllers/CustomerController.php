<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Customer;
use app\models\Order;
use app\utils\AuditLogger;
use app\utils\Csrf;
use app\utils\Validator;
use Flight;

class CustomerController
{
    /**
     * Liste paginée des clients avec recherche.
     */
    public static function index(): void
    {
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'sort' => trim((string) ($_GET['sort'] ?? 'name')),
            'dir' => strtoupper(trim((string) ($_GET['dir'] ?? 'ASC'))) === 'DESC' ? 'DESC' : 'ASC',
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) ($_GET['per_page'] ?? 10);
        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 10;
        }

        $result = Customer::paginate($filters, $page, $perPage);

        Flight::render('customers/index', [
            'customers' => $result['items'],
            'pagination' => $result,
            'filters' => $filters,
            'trashedCount' => Customer::countTrashed(),
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Clients — GargoteApp']);
    }

    /**
     * Détail d'un client et ses commandes.
     */
    public static function show(int|string $id): void
    {
        $id = (int) $id;
        $customer = Customer::find($id);
        if (!$customer) {
            Flight::notFound();
            return;
        }

        $orders = Customer::findOrders($id);

        Flight::render('customers/show', [
            'customer' => $customer,
            'orders' => $orders,
            'statuses' => Order::STATUSES,
        ], 'content');
        Flight::render('layouts/main', ['title' => $customer['name'] . ' — Clients']);
    }

    /**
     * Formulaire de création d'un client.
     */
    public static function createForm(): void
    {
        Flight::render('customers/form', [
            'customer' => ['name' => '', 'phone' => '', 'email' => '', 'address' => ''],
            'errors' => [],
            'isEdit' => false,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Nouveau client — GargoteApp']);
    }

    /**
     * Enregistre un nouveau client.
     */
    public static function store(): void
    {
        if (!Csrf::verifyOrRedirect('/customers/create')) {
            return;
        }

        $data = self::extractFormData();
        $errors = self::validate($data);

        if (!empty($errors)) {
            Flight::render('customers/form', [
                'customer' => $data,
                'errors' => $errors,
                'isEdit' => false,
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Nouveau client — GargoteApp']);
            return;
        }

        $newId = Customer::create($data);
        AuditLogger::log('CREATE', 'customer', $newId, "Création du client « {$data['name']} »");
        $_SESSION['flash_success'] = 'Client enregistré avec succès.';
        Flight::redirect('/customers/' . $newId);
    }

    /**
     * Formulaire d'édition d'un client.
     */
    public static function editForm(int|string $id): void
    {
        $id = (int) $id;
        $customer = Customer::find($id);
        if (!$customer) {
            Flight::notFound();
            return;
        }

        Flight::render('customers/form', [
            'customer' => $customer,
            'errors' => [],
            'isEdit' => true,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Modifier le client — GargoteApp']);
    }

    /**
     * Met à jour un client existant.
     */
    public static function update(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/customers/' . $id . '/edit')) {
            return;
        }

        $existing = Customer::find($id);
        if (!$existing) {
            Flight::notFound();
            return;
        }

        $data = self::extractFormData();
        $errors = self::validate($data);

        if (!empty($errors)) {
            $data['id'] = $id;
            Flight::render('customers/form', [
                'customer' => $data,
                'errors' => $errors,
                'isEdit' => true,
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Modifier le client — GargoteApp']);
            return;
        }

        Customer::update($id, $data);
        AuditLogger::log('UPDATE', 'customer', $id, "Modification du client « {$data['name']} »");
        $_SESSION['flash_success'] = 'Fiche client mise à jour.';
        Flight::redirect('/customers/' . $id);
    }

    /**
     * Supprime logiquement un client.
     */
    public static function delete(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/customers')) {
            return;
        }

        $customer = Customer::find($id);
        if (!$customer) {
            Flight::notFound();
            return;
        }

        Customer::softDelete($id);
        AuditLogger::log('DELETE', 'customer', $id, "Suppression logique du client « {$customer['name']} »");
        $_SESSION['flash_success'] = 'Client déplacé dans la corbeille.';
        Flight::redirect('/customers');
    }

    public static function trash(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) ($_GET['per_page'] ?? 10);
        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 10;
        }
        $result = Customer::paginateTrashed($page, $perPage);
        Flight::render('customers/trash', [
            'customers' => $result['items'],
            'pagination' => $result,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Corbeille Clients — GargoteApp']);
    }

    public static function restore(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/customers/trash')) {
            return;
        }
        $customer = Customer::findTrashed($id);
        if (!$customer) {
            Flight::notFound();
            return;
        }
        Customer::restore($id);
        AuditLogger::log('RESTORE', 'customer', $id, "Restauration du client « {$customer['name']} »");
        $_SESSION['flash_success'] = 'Client restauré avec succès.';
        Flight::redirect('/customers/trash');
    }

    public static function forceDelete(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/customers/trash')) {
            return;
        }
        $customer = Customer::findTrashed($id);
        if (!$customer) {
            Flight::notFound();
            return;
        }
        try {
            Customer::forceDelete($id);
            AuditLogger::log('FORCE_DELETE', 'customer', $id, "Suppression définitive du client « {$customer['name']} »");
            $_SESSION['flash_success'] = 'Client supprimé définitivement.';
        } catch (\Throwable $e) {
            $_SESSION['flash_error'] = 'Impossible de supprimer définitivement ce client.';
        }
        Flight::redirect('/customers/trash');
    }

    private static function extractFormData(): array
    {
        return [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'address' => trim((string) ($_POST['address'] ?? '')),
        ];
    }

    private static function validate(array $data): array
    {
        $validator = (new Validator())
            ->required('name', $data['name'], 'Nom complet')
            ->lengthBetween('name', $data['name'], 2, 120, 'Nom complet');

        if ($data['phone'] !== '') {
            $validator->lengthBetween('phone', $data['phone'], 6, 40, 'Téléphone');
        }
        if ($data['email'] !== '') {
            $validator->email('email', $data['email'], 'Email');
        }
        if ($data['address'] !== '') {
            $validator->lengthBetween('address', $data['address'], 3, 255, 'Adresse');
        }

        return $validator->errors();
    }
}
