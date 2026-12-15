<?php

namespace app\controllers\api\v1;

use app\models\DatePeriod;
use app\models\Order;
use app\models\Plat;
use app\models\Stock;
use app\utils\AuditLogger;
use app\utils\Validator;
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

        Flight::json([
            'data' => [
                'orders' => $result['items'],
                // 'pagination' => [
                //     'current_page' => $page,
                //     'per_page' => $perPage,
                //     'total' => $result['total'] ?? 0,
                //     'total_pages' => $result['total_pages'] ?? 0,
                // ],
                // 'filters' => $filters,
                // 'period' => $period,
                // 'statuses' => Order::STATUSES,
            ]
        ]);
    }


    public static function show(int|string $id): void
    {
        $id = (int) $id;

        $order = Order::findWithLines($id);

        if (!$order) {
            Flight::json([
                'success' => false,
                'message' => "Commande #{$id} introuvable."
            ], 404);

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
}
