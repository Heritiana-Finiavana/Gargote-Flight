<?php

namespace app\api\v2;

use app\models\DatePeriod;
use app\models\Order;
use app\api\Reponse;


class CommandeControllerV2
{
    public static function index(): void
    {
        $isOverdue = ($_GET['overdue'] ?? '') === '1';

        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'status' => strtoupper(trim((string) ($_GET['status'] ?? ''))),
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

        $perPage = (int) ($_GET['limite'] ?? 10);

        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 10;
        }

        $result = Order::paginate(
            $filters,
            $page,
            $perPage
        );

        Reponse::paginated(
            $result['items'],
            $page,
            $perPage,
            $result['total']
        );
    }
}
