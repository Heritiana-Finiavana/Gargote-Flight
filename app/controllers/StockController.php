<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Plat;
use app\models\Stock;
use app\utils\AuditLogger;
use app\utils\Csrf;
use app\utils\Validator;
use Flight;

class StockController
{
    /**
     * Affiche l'état des stocks et l'historique des mouvements.
     */
    public static function index(): void
    {
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'state' => trim((string) ($_GET['state'] ?? '')),
            'sort' => trim((string) ($_GET['sort'] ?? 'quantity')),
            'dir' => strtoupper(trim((string) ($_GET['dir'] ?? 'ASC'))) === 'DESC' ? 'DESC' : 'ASC',
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) ($_GET['per_page'] ?? 10);
        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 10;
        }

        $stocksResult = Stock::paginateStocks($filters, $page, $perPage);
        $movementsResult = Stock::paginateMovements(1, 10);

        Flight::render('stocks/index', [
            'stocks' => $stocksResult['items'],
            'pagination' => $stocksResult,
            'movements' => $movementsResult['items'],
            'filters' => $filters,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Gestion des Stocks — GargoteApp']);
    }

    /**
     * Affiche le formulaire d'entrée de stock.
     */
    public static function entryForm(): void
    {
        $plats = Plat::all();
        $selectedPlatId = (int) ($_GET['plat_id'] ?? 0);

        Flight::render('stocks/entry', [
            'plats' => $plats,
            'form' => [
                'plat_id' => $selectedPlatId > 0 ? (string) $selectedPlatId : '',
                'quantity' => '',
                'reason' => '',
            ],
            'errors' => [],
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Entrée de stock — GargoteApp']);
    }

    /**
     * Enregistre une entrée de stock pour un plat.
     */
    public static function storeEntry(): void
    {
        if (!Csrf::verifyOrRedirect('/stocks/entry')) {
            return;
        }

        $platId = trim((string) ($_POST['plat_id'] ?? ''));
        $quantity = trim((string) ($_POST['quantity'] ?? ''));
        $reason = trim((string) ($_POST['reason'] ?? ''));

        $validator = (new Validator())
            ->required('plat_id', $platId, 'Plat')
            ->required('quantity', $quantity, 'Quantité')
            ->positiveNumber('quantity', $quantity, 'Quantité');

        $plat = ($platId !== '' && ctype_digit($platId)) ? Plat::find((int) $platId) : null;
        if (!$validator->fails() && !$plat) {
            $validator->addError('plat_id', 'Le plat sélectionné est introuvable.');
        }

        if ($validator->fails()) {
            Flight::render('stocks/entry', [
                'plats' => Plat::all(),
                'form' => [
                    'plat_id' => $platId,
                    'quantity' => $quantity,
                    'reason' => $reason,
                ],
                'errors' => $validator->errors(),
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Entrée de stock — GargoteApp']);
            return;
        }

        $qtyInt = (int) $quantity;
        $userId = isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;

        Stock::addEntry((int) $platId, $qtyInt, $reason, $userId);
        AuditLogger::log('STOCK_ENTRY', 'plat', (int) $platId, "Entrée de +{$qtyInt} unité(s) pour « {$plat['name']} »");

        $_SESSION['flash_success'] = "Entrée de stock enregistrée (+{$qtyInt} pour « {$plat['name']} »).";
        Flight::redirect('/stocks');
    }
}
