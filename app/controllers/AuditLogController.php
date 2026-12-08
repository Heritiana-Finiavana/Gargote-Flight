<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\AuditLog;
use Flight;

class AuditLogController
{
    /**
     * Affiche le journal d'audit paginé et filtrable.
     */
    public static function index(): void
    {
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'action' => trim((string) ($_GET['action'] ?? '')),
            'entity_type' => trim((string) ($_GET['entity_type'] ?? '')),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) ($_GET['per_page'] ?? 10);
        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 10;
        }

        $result = AuditLog::paginate($filters, $page, $perPage);

        Flight::render('audit/index', [
            'logs' => $result['items'],
            'pagination' => $result,
            'filters' => $filters,
            'actions' => AuditLog::distinctActions(),
            'entityTypes' => AuditLog::distinctEntityTypes(),
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Journal d\'audit — GargoteApp']);
    }
}
