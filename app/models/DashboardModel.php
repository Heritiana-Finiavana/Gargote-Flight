<?php

declare(strict_types=1);

namespace app\models;

use DateTimeImmutable;
use Flight;
use PDO;

class DashboardModel
{
    public static function getTodayKpis(): array
    {
        return self::getKpis(
            DatePeriod::normalize(DatePeriod::TODAY)
        );
    }

    public static function getKpis(array $period): array
    {
        $params = [];
        $where = self::periodWhere($period, $params);

        $sql = "
            SELECT
                COUNT(DISTINCT o.id) AS orders_count,

                " . self::revenueSql() . " AS revenue,

                COUNT(DISTINCT CASE
                    WHEN o.status = 'EN_ATTENTE'
                    THEN o.id
                END) AS pending_count

            FROM orders o

            LEFT JOIN orders_lines ol
                ON ol.order_id = o.id

            WHERE {$where}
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

    public static function getEvolution(array $period): array
    {
        $unit = self::getUnit($period);
        $rows = self::fetchEvolutionRows($period);

        return self::buildEvolution($rows, $period, $unit);
    }

    private static function periodWhere(
        array $period,
        array &$params
    ): string {
        return Order::buildCommonWhere(
            [
                'date_from' => $period['date_from'],
                'date_to' => $period['date_to'],
            ],
            $params,
            false
        );
    }

    private static function fetchEvolutionRows(array $period): array
    {
        $params = [];
        $where = self::periodWhere($period, $params);

        $sql = "
            SELECT
                o.date_order AS period_date,
                COUNT(DISTINCT o.id) AS orders_count,
                " . self::revenueSql() . " AS revenue

            FROM orders o

            LEFT JOIN orders_lines ol
                ON ol.order_id = o.id

            WHERE {$where}

            GROUP BY o.date_order
            ORDER BY o.date_order ASC
        ";

        $stmt = Flight::db()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private static function revenueSql(): string
    {
        return "
            COALESCE(SUM(
                CASE
                    WHEN o.status <> '" . Order::CANCELLED_STATUS . "'
                    THEN ol.quantity * ol.unit_price
                    ELSE 0
                END
            ), 0)
        ";
    }

    private static function getUnit(array $period): string
    {
        $from = new DateTimeImmutable($period['date_from']);
        $to = new DateTimeImmutable($period['date_to']);

        $days = (int) $from->diff($to)->days + 1;

        return $days <= 30 ? 'day' : 'week';
    }

    private static function buildEvolution(
        array $rows,
        array $period,
        string $unit
    ): array {
        $values = [];

        foreach ($rows as $row) {
            $key = self::getBucketKey(
                (string) $row['period_date'],
                $unit
            );

            if (!isset($values[$key])) {
                $values[$key] = [
                    'orders' => 0,
                    'revenue' => 0,
                ];
            }

            $values[$key]['orders'] += (int) $row['orders_count'];
            $values[$key]['revenue'] += (float) $row['revenue'];
        }

        $labels = [];
        $orders = [];
        $revenue = [];

        $start = new DateTimeImmutable($period['date_from']);
        $end = new DateTimeImmutable($period['date_to']);

        if ($unit === 'week') {
            $start = $start->modify('monday this week');
            $end = $end->modify('monday this week');
            $step = '+7 days';
        } else {
            $step = '+1 day';
        }

        for (
            $date = $start;
            $date <= $end;
            $date = $date->modify($step)
        ) {
            $key = $date->format('Y-m-d');

            $labels[] = $key;
            $orders[] = $values[$key]['orders'] ?? 0;
            $revenue[] = $values[$key]['revenue'] ?? 0;
        }

        return [
            'period' => $period,
            'unit' => $unit,
            'labels' => $labels,
            'orders' => $orders,
            'revenue' => $revenue,
        ];
    }

    private static function getBucketKey(
        string $date,
        string $unit
    ): string {
        $dateObject = new DateTimeImmutable($date);

        if ($unit === 'week') {
            return $dateObject
                ->modify('monday this week')
                ->format('Y-m-d');
        }

        return $dateObject->format('Y-m-d');
    }

    /**
     * Retourne les comptes des alertes du dashboard.
     *
     * Les alertes décrivent l'état actuel des stocks et des commandes.
     * Elles ne dépendent donc pas de la période des KPI.
     */
    public static function getAlerts(): array
    {
        return [
            'low_stock_count' => self::countStockState('low'),
            'out_of_stock_count' => self::countStockState('rupture'),
            'overdue_orders_count' => self::countOverdueOrders(),
        ];
    }

    /**
     * Compte les plats correspondant à un état de stock.
     */
    private static function countStockState(string $state): int
    {
        $stateCondition = Stock::stateConditionSql($state);

        if ($stateCondition === null) {
            return 0;
        }

        $sql = "
            SELECT COUNT(*)
            FROM plats p
            LEFT JOIN stocks s
                ON s.plat_id = p.id
            WHERE p.deleted_at IS NULL
              AND {$stateCondition}
        ";

        $stmt = Flight::db()->prepare($sql);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    /**
     * Compte les commandes en attente ou en préparation
     * dont la date de commande est antérieure à aujourd'hui.
     */
    private static function countOverdueOrders(): int
    {
        $params = [];

        $where = Order::buildOverdueWhere(
            date('Y-m-d'),
            $params
        );

        $sql = "
            SELECT COUNT(*)
            FROM orders o
            WHERE {$where}
        ";

        $stmt = Flight::db()->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    
}