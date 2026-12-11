<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;

class DashboardModel
{
    public static function getTodayKpis(): array
    {
        return self::getKpis(DatePeriod::normalize(DatePeriod::TODAY));
    }

    public static function getKpis(array $period): array
    {
        $params = [];
        $filters = [
            'date_from' => $period['date_from'],
            'date_to' => $period['date_to'],
        ];

        $whereSql = Order::buildCommonWhere($filters, $params, true);

        $sql = "
            SELECT
                COUNT(DISTINCT o.id) AS orders_count,
                " . Order::totalAmountSql() . " AS revenue,
                COUNT(DISTINCT CASE
                    WHEN o.status IN ('EN_ATTENTE', 'EN_PREPARATION')
                    THEN o.id
                END) AS pending_count
            FROM orders o
            LEFT JOIN orders_lines ol ON ol.order_id = o.id
            WHERE {$whereSql}
        ";

        $stmt = Flight::db()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'orders_count' => (int) ($row['orders_count'] ?? 0),
            'revenue' => (float) ($row['revenue'] ?? 0),
            'pending_count' => (int) ($row['pending_count'] ?? 0),
            'period' => $period,
        ];
    }
}
