<?php

declare(strict_types=1);

namespace app\models;

use Flight;
use PDO;

class Category
{
    /**
     * Retourne toutes les catégories avec le nombre de plats actifs associés (paginé, filtré, trié).
     */
    public static function paginateWithPlatCount(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $offset = ($page - 1) * $perPage;

        $where = ['c.deleted_at IS NULL'];
        $params = [];
        if (!empty($filters['q'])) {
            $where[] = 'c.name LIKE :q';
            $params[':q'] = '%' . trim((string) $filters['q']) . '%';
        }
        $whereSql = implode(' AND ', $where);

        $sortMap = [
            'name' => 'c.name',
            'plats_count' => 'plats_count',
        ];
        $sortBy = $sortMap[$filters['sort'] ?? ''] ?? 'c.name';
        $sortDir = strtoupper((string) ($filters['dir'] ?? 'ASC')) === 'DESC' ? 'DESC' : 'ASC';

        $countStmt = Flight::db()->prepare("SELECT COUNT(*) FROM categories c WHERE {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT c.id, c.name, COUNT(p.id) AS plats_count
                FROM categories c
                LEFT JOIN plats p ON p.category_id = c.id AND p.deleted_at IS NULL
                WHERE {$whereSql}
                GROUP BY c.id, c.name
                ORDER BY {$sortBy} {$sortDir}, c.id ASC
                LIMIT :limit OFFSET :offset";
        $stmt = Flight::db()->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    /**
     * Retourne toutes les catégories avec le nombre de plats actifs associés.
     */
    public static function allWithPlatCount(): array
    {
        $sql = 'SELECT c.id, c.name, COUNT(p.id) AS plats_count
                FROM categories c
                LEFT JOIN plats p ON p.category_id = c.id AND p.deleted_at IS NULL
                WHERE c.deleted_at IS NULL
                GROUP BY c.id, c.name
                ORDER BY c.name ASC';
        return Flight::db()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne toutes les catégories triées par nom.
     */
    public static function all(): array
    {
        $sql = 'SELECT id, name FROM categories WHERE deleted_at IS NULL ORDER BY name ASC';
        return Flight::db()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Trouve une catégorie par son identifiant.
     */
    public static function find(int $id): ?array
    {
        $stmt = Flight::db()->prepare('SELECT id, name FROM categories WHERE id = :id AND deleted_at IS NULL');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Vérifie si un nom de catégorie existe déjà (hors ID courant).
     */
    public static function existsByName(string $name, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM categories WHERE LOWER(name) = LOWER(:name) AND deleted_at IS NULL';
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
     * Suppression logique d'une catégorie.
     */
    public static function delete(int $id): bool
    {
        $stmt = Flight::db()->prepare('UPDATE categories SET deleted_at = CURRENT_TIMESTAMP WHERE id = :id AND deleted_at IS NULL');
        return $stmt->execute([':id' => $id]);
    }

    public static function countTrashed(): int
    {
        return (int) Flight::db()->query('SELECT COUNT(*) FROM categories WHERE deleted_at IS NOT NULL')->fetchColumn();
    }

    public static function paginateTrashed(int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $offset = ($page - 1) * $perPage;
        $total = self::countTrashed();

        $stmt = Flight::db()->prepare(
            'SELECT id, name, deleted_at FROM categories WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC LIMIT :limit OFFSET :offset'
        );
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    public static function findTrashed(int $id): ?array
    {
        $stmt = Flight::db()->prepare('SELECT id, name, deleted_at FROM categories WHERE id = :id AND deleted_at IS NOT NULL');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function restore(int $id): bool
    {
        $stmt = Flight::db()->prepare('UPDATE categories SET deleted_at = NULL WHERE id = :id AND deleted_at IS NOT NULL');
        return $stmt->execute([':id' => $id]);
    }

    public static function forceDelete(int $id): bool
    {
        $stmt = Flight::db()->prepare('DELETE FROM categories WHERE id = :id AND deleted_at IS NOT NULL');
        return $stmt->execute([':id' => $id]);
    }
}
