<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;

class Category
{
    /**
     * Retourne toutes les catégories avec le nombre de plats actifs associés.
     */
    public static function allWithPlatCount(): array
    {
        $sql = 'SELECT c.id, c.name, COUNT(p.id) AS plats_count
                FROM categories c
                LEFT JOIN plats p ON p.category_id = c.id AND p.deleted_at IS NULL
                GROUP BY c.id, c.name
                ORDER BY c.name ASC';
        return Flight::db()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne toutes les catégories triées par nom.
     */
    public static function all(): array
    {
        $sql = 'SELECT id, name FROM categories ORDER BY name ASC';
        return Flight::db()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Trouve une catégorie par son identifiant.
     */
    public static function find(int $id): ?array
    {
        $stmt = Flight::db()->prepare('SELECT id, name FROM categories WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Vérifie si un nom de catégorie existe déjà (hors ID courant).
     */
    public static function existsByName(string $name, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM categories WHERE LOWER(name) = LOWER(:name)';
        $params = [':name' => trim($name)];
        if ($excludeId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $excludeId;
        }
        $stmt = Flight::db()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Crée une nouvelle catégorie et retourne son identifiant.
     */
    public static function create(string $name): int
    {
        $stmt = Flight::db()->prepare('INSERT INTO categories (name) VALUES (:name)');
        $stmt->execute([':name' => trim($name)]);
        return (int) Flight::db()->lastInsertId();
    }

    /**
     * Met à jour une catégorie existante.
     */
    public static function update(int $id, string $name): bool
    {
        $stmt = Flight::db()->prepare('UPDATE categories SET name = :name WHERE id = :id');
        return $stmt->execute([':name' => trim($name), ':id' => $id]);
    }

    /**
     * Supprime une catégorie par son identifiant.
     */
    public static function delete(int $id): bool
    {
        $stmt = Flight::db()->prepare('DELETE FROM categories WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
