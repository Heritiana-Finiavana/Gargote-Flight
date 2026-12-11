<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Order;
use app\models\DatePeriod;
use app\models\Plat;
use app\models\Stock;
use app\utils\AuditLogger;
use app\utils\Csrf;
use app\utils\Validator;
use Flight;
use PDO;

class OrderController
{
    /**
     * Liste paginée des commandes avec recherche, filtres et tri.
     */
    /**
     * Liste paginée des commandes avec recherche, filtres et tri.
     */
    public static function index(): void
    {
        $isOverdue = ($_GET['overdue'] ?? '') === '1';

        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'status' => trim((string) ($_GET['status'] ?? '')),
            'period' => trim((string) ($_GET['period'] ?? DatePeriod::TODAY)),
            'date_from' => trim((string) ($_GET['date_from'] ?? '')),
            'date_to' => trim((string) ($_GET['date_to'] ?? '')),
            'overdue' => $isOverdue,
            'sort' => trim((string) ($_GET['sort'] ?? 'date_order')),
            'dir' => strtoupper(trim((string) ($_GET['dir'] ?? 'DESC'))) === 'ASC'
                ? 'ASC'
                : 'DESC',
        ];

        if ($isOverdue) {
            // La période ordinaire ne doit pas limiter la liste des retards.
            $filters['date_from'] = '';
            $filters['date_to'] = '';

            $period = [
                'period' => DatePeriod::TODAY,
                'date_from' => '',
                'date_to' => '',
                'label' => 'Commandes en retard',
            ];
        } else {
            $period = DatePeriod::fromQuery($filters);
            $filters['period'] = $period['period'];
            $filters['date_from'] = $period['date_from'];
            $filters['date_to'] = $period['date_to'];
        }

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
            'period' => $period,
            'periodChoices' => DatePeriod::choices(),
            'statuses' => Order::STATUSES,
        ], 'content');

        Flight::render('layouts/main', [
            'title' => $isOverdue
                ? 'Commandes en retard — GargoteApp'
                : 'Commandes — GargoteApp',
        ]);
    }

    /**
     * Affiche le formulaire de création de commande avec les plats en stock.
     */
    public static function createForm(): void
    {
        $plats = Plat::all();
        $customers = Flight::db()->query('SELECT id, name FROM customers WHERE deleted_at IS NULL ORDER BY name ASC')->fetchAll(PDO::FETCH_ASSOC);

        Flight::render('orders/create', [
            'plats' => $plats,
            'customers' => $customers,
            'form' => [
                'table_number' => '',
                'customer_id' => '',
                'date_order' => date('Y-m-d'),
                'lines' => [['plat_id' => '', 'quantity' => 1, 'unit_price' => '']],

            ],
            'errors' => [],
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Nouvelle commande — GargoteApp']);
    }

    /**
     * Enregistre une nouvelle commande et effectue la sortie de stock.
     */
    public static function store(): void
    {
        if (!Csrf::verifyOrRedirect('/orders/create')) {
            return;
        }

        $tableNumber = trim((string) ($_POST['table_number'] ?? ''));
        $customerId = trim((string) ($_POST['customer_id'] ?? ''));
        $dateOrder = trim((string) ($_POST['date_order'] ?? date('Y-m-d')));
        $platIds = $_POST['plat_id'] ?? [];
        $quantities = $_POST['quantity'] ?? [];
        $unitPrices = $_POST['unit_price'] ?? [];

        $validator = (new Validator())
            ->required('table_number', $tableNumber, 'Table / Comptoir')
            ->lengthBetween('table_number', $tableNumber, 1, 100, 'Table / Comptoir')
            ->required('date_order', $dateOrder, 'Date de commande');

        // Agrégation des lignes soumises par plat_id
        $stockRequested = [];
        $lines = [];

        if (is_array($platIds) && is_array($quantities) && is_array($unitPrices)) {
            foreach ($platIds as $idx => $rawPlatId) {
                $pId = (int) $rawPlatId;
                $qty = (int) ($quantities[$idx] ?? 0);
                $rawUnitPrice = trim((string) ($unitPrices[$idx] ?? ''));

                if ($pId <= 0 || $qty <= 0) {
                    continue;
                }

                $plat = Plat::find($pId);

                if (!$plat) {
                    $validator->addError('lines', "Le plat #{$pId} est introuvable.");
                    break;
                }

                // Le prix du plat est utilisé si aucun prix personnalisé n'est renseigné.
                $unitPrice = $rawUnitPrice === ''
                    ? (float) $plat['price']
                    : (float) $rawUnitPrice;

                if ($rawUnitPrice !== '' && !is_numeric($rawUnitPrice)) {
                    $validator->addError('lines', "Le prix du plat « {$plat['name']} » doit être numérique.");
                    break;
                }

                if ($unitPrice <= 0) {
                    $validator->addError('lines', "Le prix du plat « {$plat['name']} » doit être supérieur à zéro.");
                    break;
                }

                // Quantité totale utilisée pour la vérification du stock.
                $stockRequested[$pId] = ($stockRequested[$pId] ?? 0) + $qty;

                $lines[] = [
                    'plat_id' => $pId,
                    'quantity' => $qty,
                    'unit_price' => round($unitPrice, 2),
                ];
            }
        }

        if (empty($lines)) {
            $validator->addError('lines', 'Veuillez sélectionner au moins un plat avec une quantité positive.');
        }

        if (!$validator->fails()) {
            foreach ($stockRequested as $pId => $qty) {
                $plat = Plat::find($pId);

                if (!$plat) {
                    $validator->addError('lines', "Le plat #{$pId} est introuvable.");
                    break;
                }

                $availableQty = Stock::getQuantity($pId);

                if ($availableQty < $qty) {
                    $validator->addError('lines', "Stock insuffisant pour « {$plat['name']} » (disponible : {$availableQty}, demandé : {$qty}).");
                    break;
                }
            }
        }

        if ($validator->fails()) {
            $submittedLines = [];

            if (is_array($platIds) && is_array($quantities) && is_array($unitPrices)) {
                foreach ($platIds as $idx => $rawPlatId) {
                    $submittedLines[] = [
                        'plat_id' => (string) $rawPlatId,
                        'quantity' => max(1, (int) ($quantities[$idx] ?? 1)),
                        'unit_price' => (string) ($unitPrices[$idx] ?? ''),
                    ];
                }
            }

            if (empty($submittedLines)) {
                $submittedLines = [['plat_id' => '', 'quantity' => 1, 'unit_price' => '']];
            }
            $customers = Flight::db()->query('SELECT id, name FROM customers WHERE deleted_at IS NULL ORDER BY name ASC')->fetchAll(PDO::FETCH_ASSOC);
            Flight::render('orders/create', [
                'plats' => Plat::all(),
                'customers' => $customers,
                'form' => [
                    'table_number' => $tableNumber,
                    'customer_id' => $customerId,
                    'date_order' => $dateOrder,
                    'lines' => $submittedLines,
                ],
                'errors' => $validator->errors(),
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Nouvelle commande — GargoteApp']);
            return;
        }

        $userId = isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;

        try {
            $orderId = Order::createWithLines([
                'table_number' => $tableNumber,
                'customer_id' => $customerId,
                'date_order' => $dateOrder,
            ], $lines, $userId);

            AuditLogger::log('CREATE', 'order', $orderId, "Création de la commande #{$orderId} ({$tableNumber}) avec sortie de stock");
            $_SESSION['flash_success'] = "Commande #{$orderId} enregistrée et stock mis à jour.";
            Flight::redirect('/orders/' . $orderId);
        } catch (\Throwable $e) {
            $_SESSION['flash_error'] = $e->getMessage();
            Flight::redirect('/orders/create');
        }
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

        $history = Order::findStatusHistory($id);
        $allowedNext = Order::allowedNextStatuses((string) $order['status']);

        Flight::render('orders/show', [
            'order' => $order,
            'statuses' => Order::STATUSES,
            'history' => $history,
            'allowedNext' => $allowedNext,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Commande #' . $id . ' — GargoteApp']);
    }

    /**
     * Changement de statut d'une commande avec contrôle strict des transitions.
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

        $oldStatus = (string) $order['status'];
        if (!Order::canTransition($oldStatus, $newStatus)) {
            $oldLabel = Order::STATUSES[$oldStatus] ?? $oldStatus;
            $newLabel = Order::STATUSES[$newStatus] ?? $newStatus;
            $_SESSION['flash_error'] = "Transition interdite : impossible de passer de « {$oldLabel} » à « {$newLabel} ».";
            Flight::redirect('/orders/' . $id);
            return;
        }

        $userId = isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;
        Order::updateStatus($id, $newStatus, $userId);

        if ($newStatus === 'ANNULEE') {
            Stock::restoreForOrder($id, $userId);
        }

        AuditLogger::log('UPDATE_STATUS', 'order', $id, "Changement de statut : {$oldStatus} -> {$newStatus}");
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

        $oldStatus = (string) $order['status'];
        if (!Order::canTransition($oldStatus, 'ANNULEE')) {
            $_SESSION['flash_error'] = 'Cette commande ne peut plus être annulée dans son statut actuel.';
            Flight::redirect('/orders/' . $id);
            return;
        }

        $userId = isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;
        Order::updateStatus($id, 'ANNULEE', $userId);
        Stock::restoreForOrder($id, $userId);
        AuditLogger::log('CANCEL', 'order', $id, "Annulation de la commande #{$id} ({$oldStatus} -> ANNULEE) et réintégration du stock");
        $_SESSION['flash_success'] = 'La commande #' . $id . ' a été annulée et les quantités ont été réintégrées au stock.';
        Flight::redirect('/orders/' . $id);
    }
}