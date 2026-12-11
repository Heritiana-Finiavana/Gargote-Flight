<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Category;
use app\models\DashboardModel;
use app\models\DatePeriod;
use app\models\Plat;
use Flight;

class HomeController
{
    /**
     * Page d'accueil :
     * - Utilisateur connecté : tableau de bord applicatif (home.php)
     * - Visiteur non connecté : catalogue des plats + boutons Connexion / Inscription (home_visitor.php)
     */
    public static function index(): void
    {
        if (!empty($_SESSION['user']['id'])) {
            $period = DatePeriod::fromQuery($_GET);
            $dashboard = DashboardModel::getKpis($period);

            Flight::render('home', [
                'dashboard' => $dashboard,
                'period' => $period,
                'periodChoices' => DatePeriod::choices(),
            ], 'content');

            Flight::render('layouts/main', [
                'title' => 'Accueil — GargoteApp',
            ]);
            return;
        }

        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'category_id' => $_GET['category_id'] ?? '',
            'available' => $_GET['available'] ?? '',
            'sort' => trim((string) ($_GET['sort'] ?? 'category')),
            'dir' => strtoupper(trim((string) ($_GET['dir'] ?? 'ASC'))) === 'DESC' ? 'DESC' : 'ASC',
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) ($_GET['per_page'] ?? 10);
        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 10;
        }

        $result = Plat::paginate($filters, $page, $perPage);
        $categories = Category::all();

        Flight::render('home_visitor', [
            'plats' => $result['items'],
            'pagination' => $result,
            'categories' => $categories,
            'filters' => $filters,
        ], 'content');
        Flight::render('layouts/main', [
            'title' => 'Carte des plats — GargoteApp',
        ]);
    }
}
