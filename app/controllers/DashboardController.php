<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\DashboardModel;
use app\models\DatePeriod;
use Flight;

class DashboardController
{
    public static function evolution(): void
    {
        try {
            $period = DatePeriod::fromQuery($_GET);

            $evolution = DashboardModel::getEvolution($period);

            Flight::json(
                $evolution,
                200,
                true,
                'utf-8',
                JSON_PRETTY_PRINT
            );
        } catch (\Throwable $e) {
            Flight::json(
                [
                    'error' => true,
                    'message' => 'Impossible de charger les données du graphique.',
                ],
                500,
                true,
                'utf-8',
                JSON_PRETTY_PRINT
            );
        }
    }
}