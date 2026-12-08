<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Order;
use app\utils\AuditLogger;
use app\utils\Csrf;
use app\utils\Validator;
use Flight;

class OrderController
{
    /**
     * Liste paginée des commandes avec recherche, filtres et tri.
     */
    public static function index(): void
    {
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'status' => trim((string) ($_GET['status'] ?? '')),
            'date_from' => trim((string) ($_GET['date_from'] ?? '')),
            'date_to' => trim((string) ($_GET['date_to'] ?? '')),
            'sort' => trim((string) ($_GET['sort'] ?? 'date_order')),
            'dir' => strtoupper(trim((string) ($_GET['dir'] ?? 'DESC'))) === 'ASC' ? 'ASC' : 'DESC',
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) ($_GET['per_page'] ?? 10);
        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 10;
        }

        $result = Order::paginate($filters, $page, $perPage);

        Flight::render('orders/index', [
            'orders' => $result['items'],
            'pagination' => $result,
            'filters' => $filters,
            'statuses' => Order::STATUSES,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Commandes — GargoteApp']);
    }

    /**
     * Vue détaillée d'une commande.
     */
    public static function show(int|string $id): void
    {
        $id = (int) $id;
        $order = Order::findWithLines($id);
        if (!$order) {
            Flight::notFound();
            return;
        }

        Flight::render('orders/show', [
            'order' => $order,
            'statuses' => Order::STATUSES,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Commande #' . $id . ' — GargoteApp']);
    }

    /**
     * Changement de statut d'une commande.
     */
    public static function updateStatus(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/orders/' . $id)) {
            return;
        }

        $order = Order::findWithLines($id);
        if (!$order) {
            Flight::notFound();
            return;
        }

        $newStatus = trim((string) ($_POST['status'] ?? ''));
        $validator = (new Validator())
            ->required('status', $newStatus, 'Statut')
            ->inList('status', $newStatus, array_keys(Order::STATUSES), 'Statut');

        if ($validator->fails()) {
            $_SESSION['flash_error'] = 'Statut de commande invalide.';
            Flight::redirect('/orders/' . $id);
            return;
        }

        Order::updateStatus($id, $newStatus);
        AuditLogger::log('UPDATE_STATUS', 'order', $id, "Changement de statut vers {$newStatus}");
        $_SESSION['flash_success'] = 'Statut de la commande #' . $id . ' mis à jour (' . Order::STATUSES[$newStatus] . ').';
        Flight::redirect('/orders/' . $id);
    }

    /**
     * Annulation d'une commande.
     */
    public static function cancel(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/orders/' . $id)) {
            return;
        }

        $order = Order::findWithLines($id);
        if (!$order) {
            Flight::notFound();
            return;
        }

        if ($order['status'] === 'ANNULEE') {
            $_SESSION['flash_error'] = 'Cette commande est déjà annulée.';
            Flight::redirect('/orders/' . $id);
            return;
        }

        Order::updateStatus($id, 'ANNULEE');
        AuditLogger::log('CANCEL', 'order', $id, "Annulation de la commande #{$id}");
        $_SESSION['flash_success'] = 'La commande #' . $id . ' a été annulée.';
        Flight::redirect('/orders/' . $id);
    }
}
