<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Category;
use app\models\Plat;
use app\utils\AuditLogger;
use app\utils\Csrf;
use app\utils\Validator;
use Flight;

class PlatController
{
    /**
     * Affiche la liste des plats avec filtres.
     */
    public static function index(): void
    {
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'category_id' => $_GET['category_id'] ?? '',
            'available' => $_GET['available'] ?? '',
            'sort' => trim((string) ($_GET['sort'] ?? 'name')),
            'dir' => strtoupper(trim((string) ($_GET['dir'] ?? 'ASC'))) === 'DESC' ? 'DESC' : 'ASC',
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) ($_GET['per_page'] ?? 10);
        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 10;
        }

        $result = Plat::paginate($filters, $page, $perPage);
        $categories = Category::all();

        Flight::render('plats/index', [
            'plats' => $result['items'],
            'pagination' => $result,
            'categories' => $categories,
            'filters' => $filters,
            'trashedCount' => Plat::countTrashed(),
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Plats & Menu — GargoteApp']);
    }

    /**
     * Affiche le formulaire de création d'un plat.
     */
    public static function createForm(): void
    {
        $categories = Category::all();
        Flight::render('plats/form', [
            'plat' => [
                'name' => '',
                'price' => '',
                'category_id' => '',
                'is_available' => 1,
            ],
            'categories' => $categories,
            'errors' => [],
            'isEdit' => false,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Nouveau plat — GargoteApp']);
    }

    /**
     * Traite la création d'un plat.
     */
    public static function store(): void
    {
        if (!Csrf::verifyOrRedirect('/plats/create')) {
            return;
        }
        $data = self::extractFormData();
        $errors = self::validate($data);

        if (!empty($errors)) {
            Flight::render('plats/form', [
                'plat' => $data,
                'categories' => Category::all(),
                'errors' => $errors,
                'isEdit' => false,
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Nouveau plat — GargoteApp']);
            return;
        }

        $newId = Plat::create($data);
        AuditLogger::log('CREATE', 'plat', $newId, "Création du plat « {$data['name']} »");
        $_SESSION['flash_success'] = 'Plat ajouté à la carte avec succès.';
        Flight::redirect('/plats');
    }

    /**
     * Affiche le formulaire d'édition d'un plat.
     */
    public static function editForm(int|string $id): void
    {
        $id = (int) $id;
        $plat = Plat::find($id);
        if (!$plat) {
            Flight::notFound();
            return;
        }

        Flight::render('plats/form', [
            'plat' => $plat,
            'categories' => Category::all(),
            'errors' => [],
            'isEdit' => true,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Modifier le plat — GargoteApp']);
    }

    /**
     * Traite la mise à jour d'un plat.
     */
    public static function update(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/plats/' . $id . '/edit')) {
            return;
        }
        $existing = Plat::find($id);
        if (!$existing) {
            Flight::notFound();
            return;
        }

        $data = self::extractFormData();
        $errors = self::validate($data);

        if (!empty($errors)) {
            $data['id'] = $id;
            Flight::render('plats/form', [
                'plat' => $data,
                'categories' => Category::all(),
                'errors' => $errors,
                'isEdit' => true,
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Modifier le plat — GargoteApp']);
            return;
        }

        Plat::update($id, $data);
        AuditLogger::log('UPDATE', 'plat', $id, "Mise à jour du plat « {$data['name']} »");
        $_SESSION['flash_success'] = 'Plat mis à jour avec succès.';
        Flight::redirect('/plats');
    }

    /**
     * Bascule la disponibilité d'un plat.
     */
    public static function toggleAvailability(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/plats')) {
            return;
        }
        $plat = Plat::find($id);
        if (!$plat) {
            Flight::notFound();
            return;
        }

        Plat::toggleAvailability($id);
        $stateText = $plat['is_available'] ? 'en rupture' : 'disponible';
        AuditLogger::log('TOGGLE_AVAILABILITY', 'plat', $id, "Plat « {$plat['name']} » marqué {$stateText}");
        $_SESSION['flash_success'] = $plat['is_available']
            ? 'Le plat est maintenant marqué en rupture.'
            : 'Le plat est de nouveau disponible.';
        Flight::redirect('/plats');
    }

    /**
     * Supprime logiquement un plat.
     */
    public static function delete(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/plats')) {
            return;
        }
        $plat = Plat::find($id);
        if (!$plat) {
            Flight::notFound();
            return;
        }

        Plat::softDelete($id);
        AuditLogger::log('DELETE', 'plat', $id, "Suppression logique du plat « {$plat['name']} »");
        $_SESSION['flash_success'] = 'Plat déplacé dans la corbeille.';
        Flight::redirect('/plats');
    }

    public static function trash(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) ($_GET['per_page'] ?? 10);
        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 10;
        }
        $result = Plat::paginateTrashed($page, $perPage);
        Flight::render('plats/trash', [
            'plats' => $result['items'],
            'pagination' => $result,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Corbeille Plats — GargoteApp']);
    }

    public static function restore(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/plats/trash')) {
            return;
        }
        $plat = Plat::findTrashed($id);
        if (!$plat) {
            Flight::notFound();
            return;
        }
        Plat::restore($id);
        AuditLogger::log('RESTORE', 'plat', $id, "Restauration du plat « {$plat['name']} »");
        $_SESSION['flash_success'] = 'Plat restauré avec succès.';
        Flight::redirect('/plats/trash');
    }

    public static function forceDelete(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/plats/trash')) {
            return;
        }
        $plat = Plat::findTrashed($id);
        if (!$plat) {
            Flight::notFound();
            return;
        }
        try {
            Plat::forceDelete($id);
            AuditLogger::log('FORCE_DELETE', 'plat', $id, "Suppression définitive du plat « {$plat['name']} »");
            $_SESSION['flash_success'] = 'Plat supprimé définitivement.';
        } catch (\Throwable $e) {
            $_SESSION['flash_error'] = 'Impossible de supprimer définitivement ce plat car il est utilisé dans des commandes existantes.';
        }
        Flight::redirect('/plats/trash');
    }

    private static function extractFormData(): array
    {
        return [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'price' => trim((string) ($_POST['price'] ?? '')),
            'category_id' => trim((string) ($_POST['category_id'] ?? '')),
            'is_available' => isset($_POST['is_available']) ? 1 : 0,
        ];
    }

    private static function validate(array $data): array
    {
        $validator = (new Validator())
            ->required('name', $data['name'], 'Nom du plat')
            ->lengthBetween('name', $data['name'], 2, 100, 'Nom du plat')
            ->positiveNumber('price', $data['price'], 'Prix unitaire');

        if ($data['category_id'] !== '' && !Category::find((int) $data['category_id'])) {
            $validator->addError('category_id', 'La catégorie sélectionnée est invalide.');
        }

        return $validator->errors();
    }
}
