<?php

namespace app\api\v1;

use app\models\DatePeriod;
use app\models\Order;
use app\models\Plat;
use app\models\Stock;
use app\utils\AuditLogger;
use app\utils\Validator;
use app\api\Reponse;
use Flight;

class CommandeControllerV1
{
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

        Reponse::ok($result['items'], 200);
    }


    public static function show(int|string $id): void
    {
        $id = (int) $id;

        $order = Order::findWithLines($id);

        if (!$order) {
            Reponse::erreur("Commande introuvable " . $id, 200);
            return;
        }

        $history = Order::findStatusHistory($id);

        $allowedNext = Order::allowedNextStatuses(
            (string) $order['status']
        );

        Flight::json([
            'success' => true,
            'message' => 'Commande récupérée avec succès.',
            'data' => [
                'order' => $order,
                'statuses' => Order::STATUSES,
                'history' => $history,
                'allowed_next_statuses' => $allowedNext,
            ]
        ], 200);
    }

    public static function create(): void
    {
        $rawBody = Flight::request()->getBody();
        $data = json_decode($rawBody, true);

        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        $erreurs = Order::valider($data);
        if (!empty($erreurs)) {
            $premierChamp = array_key_first($erreurs);
            Reponse::erreur($premierChamp . ' : ' . $erreurs[$premierChamp], 400);
            return;
        }

        $tableNumber = trim((string) $data['table_number']);
        $customerId  = !empty($data['customer_id']) ? (int) $data['customer_id'] : null;
        $dateOrder   = trim((string) $data['date_order']);
        $lines       = $data['lines'] ?? [];

        if (!is_array($lines) || count($lines) === 0) {
            Reponse::erreur('lines : obligatoire', 400);
            return;
        }

        foreach ($lines as $line) {
            if (
                !is_array($line)
                || empty($line['plat_id'])
                || empty($line['quantity'])
                || (int) $line['quantity'] <= 0
                || !isset($line['unit_price'])
                || !is_numeric($line['unit_price'])
                || (float) $line['unit_price'] < 0
            ) {
                Reponse::erreur('Ligne de commande invalide (plat_id, quantity, unit_price)', 400);
                return;
            }
        }

        try {
            $id = Order::createWithLines([
                'customer_id'  => $customerId,
                'table_number' => $tableNumber,
                'date_order'   => $dateOrder,
                'status'       => $data['status'] ?? 'EN_ATTENTE',
            ], $lines);
        } catch (\Throwable $e) {
            Reponse::erreur('Impossible de créer la commande : ' . $e->getMessage(), 400);
            return;
        }

        $commande = Order::findWithLines($id);

        Flight::response()->header('Location', '/api/v1/commandes/' . $id);

        Reponse::ok($commande, 201);
    }

    public static function update(string $id): void
    {
        if (!ctype_digit($id) || (int) $id <= 0) {
            Reponse::erreur('Identifiant de commande invalide', 400);
            return;
        }
        $orderId = (int) $id;

        $existing = Order::findWithLines($orderId);
        if (!$existing) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }

        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        $erreurs = Order::valider($data, true);
        if (!empty($erreurs)) {
            $premierChamp = array_key_first($erreurs);
            Reponse::erreur($premierChamp . ' : ' . $erreurs[$premierChamp], 400);
            return;
        }

        $updated = Order::update($orderId, $data);
        if (!$updated) {
            Reponse::erreur('Modification impossible ou transition de statut invalide', 400);
            return;
        }

        $updatedOrder = Order::findWithLines($orderId);

        Reponse::ok($updatedOrder, 200);
    }

    public static function delete(string $id): void
    {
        if (!ctype_digit($id) || (int) $id <= 0) {
            Reponse::erreur('Identifiant de commande invalide', 400);
            return;
        }
        $orderId = (int) $id;

        if (!Order::findWithLines($orderId)) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }

        if (!Order::delete($orderId)) {
            Reponse::erreur('Impossible de supprimer la commande', 400);
            return;
        }

        Reponse::ok(['message' => 'Commande supprimée avec succès'], 204);
    }
}
