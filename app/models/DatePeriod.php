<?php

declare(strict_types=1);

namespace app\models;

use DateTimeImmutable;

class DatePeriod
{
    public const TODAY = 'today';
    public const LAST_7_DAYS = '7d';
    public const LAST_30_DAYS = '30d';
    public const CUSTOM = 'custom';

    public static function fromQuery(array $query): array
    {
        return self::normalize(
            trim((string) ($query['period'] ?? self::TODAY)),
            trim((string) ($query['date_from'] ?? '')),
            trim((string) ($query['date_to'] ?? ''))
        );
    }

    public static function normalize(
        string $period,
        string $dateFrom = '',
        string $dateTo = ''
    ): array {
        $today = new DateTimeImmutable('today');

        switch ($period) {
            case self::LAST_7_DAYS:
                $from = $today->modify('-6 days');
                $to = $today;
                $label = '7 derniers jours';
                break;

            case self::LAST_30_DAYS:
                $from = $today->modify('-29 days');
                $to = $today;
                $label = '30 derniers jours';
                break;

            case self::CUSTOM:
                if (
                    !self::isValidDate($dateFrom) ||
                    !self::isValidDate($dateTo)
                ) {
                    return self::normalize(self::TODAY);
                }

                $from = new DateTimeImmutable($dateFrom);
                $to = new DateTimeImmutable($dateTo);

                if ($from > $to) {
                    return self::normalize(self::TODAY);
                }

                $label = 'Période personnalisée';
                break;

            case self::TODAY:
            default:
                $period = self::TODAY;
                $from = $today;
                $to = $today;
                $label = 'Aujourd’hui';
                break;
        }

        return [
            'period' => $period,
            'date_from' => $from->format('Y-m-d'),
            'date_to' => $to->format('Y-m-d'),
            'label' => $label,
        ];
    }

    public static function isValidDate(string $date): bool
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $parsed !== false
            && $parsed->format('Y-m-d') === $date;
    }

    public static function choices(): array
    {
        return [
            self::TODAY => 'Aujourd’hui',
            self::LAST_7_DAYS => '7 derniers jours',
            self::LAST_30_DAYS => '30 derniers jours',
            self::CUSTOM => 'Personnalisée',
        ];
    }
}