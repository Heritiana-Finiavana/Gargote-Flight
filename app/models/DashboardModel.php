<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;
use DateTimeImmutable;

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

    public static function getEvolution(array $period): array
    {
        $rows = self::fetchEvolutionRows($period);

        $from = new DateTimeImmutable($period['date_from']);
        $to = new DateTimeImmutable($period['date_to']);
        $days = (int) $from->diff($to)->days + 1;

        if ($days <= 30) {
            return self::buildDailyEvolution($rows, $period);
        }

        return self::buildWeeklyEvolution($rows, $period);
    }

    private static function fetchEvolutionRows(array $period): array
    {
        $params = [];

        $filters = [
            'date_from' => $period['date_from'],
            'date_to' => $period['date_to'],
        ];

        $whereSql = Order::buildCommonWhere(
            $filters,
            $params,
            true
        );

        $sql = "
            SELECT
                o.date_order AS period_date,
                COUNT(DISTINCT o.id) AS orders_count,
                " . Order::totalAmountSql() . " AS revenue
            FROM orders o
            LEFT JOIN orders_lines ol
                ON ol.order_id = o.id
            WHERE {$whereSql}
            GROUP BY o.date_order
            ORDER BY o.date_order ASC
        ";

        $stmt = Flight::db()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private static function buildDailyEvolution(
        array $rows,
        array $period
    ): array {
        $values = [];

        foreach ($rows as $row) {
            $date = (string) $row['period_date'];

            $values[$date] = [
                'orders' => (int) $row['orders_count'],
                'revenue' => (float) $row['revenue'],
            ];
        }

        $labels = [];
        $orders = [];
        $revenue = [];

        $from = new DateTimeImmutable($period['date_from']);
        $to = new DateTimeImmutable($period['date_to']);

        for (
            $date = $from;
            $date <= $to;
            $date = $date->modify('+1 day')
        ) {
            $key = $date->format('Y-m-d');

            $labels[] = $key;
            $orders[] = $values[$key]['orders'] ?? 0;
            $revenue[] = $values[$key]['revenue'] ?? 0;
        }

        return [
            'period' => $period,
            'unit' => 'day',
            'labels' => $labels,
            'orders' => $orders,
            'revenue' => $revenue,
        ];
    }

    private static function buildWeeklyEvolution(
        array $rows,
        array $period
    ): array {
        $values = [];

        foreach ($rows as $row) {
            $date = new DateTimeImmutable((string) $row['period_date']);
            $weekStart = $date->modify('monday this week')->format('Y-m-d');

            if (!isset($values[$weekStart])) {
                $values[$weekStart] = [
                    'orders' => 0,
                    'revenue' => 0,
                ];
            }

            $values[$weekStart]['orders'] += (int) $row['orders_count'];
            $values[$weekStart]['revenue'] += (float) $row['revenue'];
        }

        $labels = [];
        $orders = [];
        $revenue = [];

        $from = new DateTimeImmutable($period['date_from']);
        $to = new DateTimeImmutable($period['date_to']);

        $firstWeek = $from->modify('monday this week');
        $lastWeek = $to->modify('monday this week');

        for (
            $week = $firstWeek;
            $week <= $lastWeek;
            $week = $week->modify('+7 days')
        ) {
            $key = $week->format('Y-m-d');

            $labels[] = $key;
            $orders[] = $values[$key]['orders'] ?? 0;
            $revenue[] = $values[$key]['revenue'] ?? 0;
        }

        return [
            'period' => $period,
            'unit' => 'week',
            'labels' => $labels,
            'orders' => $orders,
            'revenue' => $revenue,
        ];
    }
}