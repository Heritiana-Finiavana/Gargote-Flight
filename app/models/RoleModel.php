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