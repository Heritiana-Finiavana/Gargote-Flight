<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Category;
use Flight;

class CategoryController
{
    /**
     * Affiche la liste des catégories.
     */
    public static function index(): void
    {
        $categories = Category::allWithPlatCount();
        Flight::render('categories/index', ['categories' => $categories], 'content');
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

        Category::create($name);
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
        $_SESSION['flash_success'] = 'Catégorie mise à jour avec succès.';
        Flight::redirect('/categories');
    }

    /**
     * Supprime une catégorie.
     */
    public static function delete(int|string $id): void
    {
        $id = (int) $id;
        $category = Category::find($id);
        if (!$category) {
            Flight::notFound();
            return;
        }

        Category::delete($id);
        $_SESSION['flash_success'] = 'Catégorie supprimée.';
        Flight::redirect('/categories');
    }

    private static function validate(string $name, ?int $excludeId = null): array
    {
        $errors = [];
        if ($name === '') {
            $errors['name'] = 'Le nom de la catégorie est requis.';
        } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 80) {
            $errors['name'] = 'Le nom doit contenir entre 2 et 80 caractères.';
        } elseif (Category::existsByName($name, $excludeId)) {
            $errors['name'] = 'Cette catégorie existe déjà.';
        }
        return $errors;
    }
}
