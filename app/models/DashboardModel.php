<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;

class DashboardModel
{
    public static function getTodayKpis(): array
    {
        $today = self::today();
        $row = self::fetchTodayKpisRow($today);

        return self::mapKpis($row, $today);
    }

    private static function today(): string
    {
        return date('Y-m-d');
    }

    private static function fetchTodayKpisRow(string $today): array
    {
        $stmt = Flight::db()->prepare(self::todayKpisSql());
        $stmt->execute([':today' => $today]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    private static function todayKpisSql(): string
    {
        return "
        SELECT
            (" . self::ordersTodaySubquery() . ") AS orders_today,
            (" . self::revenueTodaySubquery() . ") AS revenue_today,
            (" . self::pendingTodaySubquery() . ") AS pending_today
    ";
    }

    private static function ordersTodaySubquery(): string
    {
        return "
        SELECT COUNT(*)
        FROM orders o
        WHERE o.deleted_at IS NULL
          AND o.date_order = :today
    ";
    }

    private static function revenueTodaySubquery(): string
    {
        return "
        SELECT COALESCE(SUM(ol.quantity * ol.unit_price), 0)
        FROM orders o
        JOIN orders_lines ol ON ol.order_id = o.id
        WHERE o.deleted_at IS NULL
          AND o.date_order = :today
          AND o.status <> 'ANNULEE'
    ";
    }

    private static function pendingTodaySubquery(): string
    {
        return "
        SELECT COUNT(*)
        FROM orders o
        WHERE o.deleted_at IS NULL
          AND o.date_order = :today
          AND o.status = 'EN_ATTENTE'
    ";
    }

    private static function mapKpis(array $row, string $today): array
    {
        return [
            'orders_today' => (int) ($row['orders_today'] ?? 0),
            'revenue_today' => (float) ($row['revenue_today'] ?? 0),
            'pending_today' => (int) ($row['pending_today'] ?? 0),
            'date' => $today,
        ];
    }
}