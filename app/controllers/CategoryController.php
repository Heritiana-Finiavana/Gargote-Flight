<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Category;
use app\utils\AuditLogger;
use app\utils\Csrf;
use app\utils\Validator;
use Flight;

class CategoryController
{
    /**
     * Affiche la liste des catégories.
     */
    public static function index(): void
    {
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'sort' => trim((string) ($_GET['sort'] ?? 'name')),
            'dir' => strtoupper(trim((string) ($_GET['dir'] ?? 'ASC'))) === 'DESC' ? 'DESC' : 'ASC',
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = (int) ($_GET['per_page'] ?? 10);
        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 10;
        }
        $result = Category::paginateWithPlatCount($filters, $page, $perPage);

        Flight::render('categories/index', [
            'categories' => $result['items'],
            'pagination' => $result,
            'filters' => $filters,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Catégories — GargoteApp']);
    }

    /**
     * Affiche le formulaire de création d'une catégorie.
     */
    public static function createForm(): void
    {
        Flight::render('categories/form', [
            'category' => ['name' => ''],
            'errors' => [],
            'isEdit' => false,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Nouvelle catégorie — GargoteApp']);
    }

    /**
     * Traite la création d'une catégorie.
     */
    public static function store(): void
    {
        if (!Csrf::verifyOrRedirect('/categories/create')) {
            return;
        }
        $name = trim((string) ($_POST['name'] ?? ''));
        $errors = self::validate($name);

        if (!empty($errors)) {
            Flight::render('categories/form', [
                'category' => ['name' => $name],
                'errors' => $errors,
                'isEdit' => false,
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Nouvelle catégorie — GargoteApp']);
            return;
        }

        $newId = Category::create($name);
        AuditLogger::log('CREATE', 'category', $newId, "Création de la catégorie « {$name} »");
        $_SESSION['flash_success'] = 'Catégorie créée avec succès.';
        Flight::redirect('/categories');
    }

    /**
     * Affiche le formulaire d'édition d'une catégorie.
     */
    public static function editForm(int|string $id): void
    {
        $id = (int) $id;
        $category = Category::find($id);
        if (!$category) {
            Flight::notFound();
            return;
        }

        Flight::render('categories/form', [
            'category' => $category,
            'errors' => [],
            'isEdit' => true,
        ], 'content');
        Flight::render('layouts/main', ['title' => 'Modifier la catégorie — GargoteApp']);
    }

    /**
     * Traite la mise à jour d'une catégorie.
     */
    public static function update(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/categories/' . $id . '/edit')) {
            return;
        }
        $category = Category::find($id);
        if (!$category) {
            Flight::notFound();
            return;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $errors = self::validate($name, $id);

        if (!empty($errors)) {
            Flight::render('categories/form', [
                'category' => ['id' => $id, 'name' => $name],
                'errors' => $errors,
                'isEdit' => true,
            ], 'content');
            Flight::render('layouts/main', ['title' => 'Modifier la catégorie — GargoteApp']);
            return;
        }

        Category::update($id, $name);
        AuditLogger::log('UPDATE', 'category', $id, "Modification de la catégorie « {$name} »");
        $_SESSION['flash_success'] = 'Catégorie mise à jour avec succès.';
        Flight::redirect('/categories');
    }

    /**
     * Supprime une catégorie.
     */
    public static function delete(int|string $id): void
    {
        $id = (int) $id;
        if (!Csrf::verifyOrRedirect('/categories')) {
            return;
        }
        $category = Category::find($id);
        if (!$category) {
            Flight::notFound();
            return;
        }

        Category::delete($id);
        AuditLogger::log('DELETE', 'category', $id, "Suppression de la catégorie « {$category['name']} »");
        $_SESSION['flash_success'] = 'Catégorie supprimée.';
        Flight::redirect('/categories');
    }

    private static function validate(string $name, ?int $excludeId = null): array
    {
        $validator = (new Validator())
            ->required('name', $name, 'Nom de la catégorie')
            ->lengthBetween('name', $name, 2, 80, 'Nom de la catégorie');

        if (!$validator->fails() && Category::existsByName($name, $excludeId)) {
            $validator->addError('name', 'Cette catégorie existe déjà.');
        }

        return $validator->errors();
    }
}
