<?php

namespace app\models;

use Flight;
use PDO;

class RoleModel
{

    private function db(): PDO
    {
        return Flight::db();
    }

    public static function all(): array
    {
        return Flight::db()->query('SELECT id, code, label FROM roles ORDER BY id ASC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findById(int $id): ?array
    {
        $stmt = Flight::db()->prepare('SELECT id, code, label FROM roles WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findRoleByCode(string $code)
    {
        $query = 'SELECT * FROM roles 
            WHERE code = :code
            LIMIT 1';

        $stmt = $this->db()->prepare($query);
        $stmt->execute([
            'code' => $code
        ]);

        $role = $stmt->fetch();

        return $role ?: null;
    }
}