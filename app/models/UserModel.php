<?php

namespace app\models;

use Flight;
use PDO;
use app\models\RoleModel;

class UserModel
{


    private function db(): PDO
    {
        return Flight::db();
    }

    public function findUserByEmail(string $email)
    {
        $query = 'SELECT u.*, r.code as role_code, r.label as role_label
            FROM users u
            JOIN roles r ON r.id = u.role_id 
            WHERE email = :email AND u.deleted_at IS NULL 
            LIMIT 1';

        $stmt = $this->db()->prepare($query);
        $stmt->execute([
            'email' => $email
        ]);
        $user = $stmt->fetch();

        return $user ? $user : null;
    }

    public function getUserById(int $id)
    {
        $query = 'SELECT u.*, r.code as role_code, r.label as role_label
            FROM users u
            JOIN roles r ON r.id = u.role_id 
            WHERE u.id = :id AND u.deleted_at IS NULL 
            LIMIT 1';

        $stmt = $this->db()->prepare($query);
        $stmt->execute([
            'id' => $id
        ]);
        $user = $stmt->fetch();

        return $user ? $user : null;
    }

    public function createUser(string $name, string $email, string $passwordHash, string $roleCode = 'USER'): int
    {

        $roleModel = new RoleModel();
        $role = $roleModel->findRoleByCode($roleCode);

        $roleId = $role ? $role['id'] : null;

        if ($roleId === null) {
            throw new \Exception("Role with code '$roleCode' not found.");
        }

        $query = 'INSERT INTO users (name, email, password, role_id, email_verified_at) 
            VALUES (:name, :email, :password, :role_id, :email_verified_at)';

        $stmt = $this->db()->prepare($query);
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $passwordHash,
            'role_id' => $roleId,
            'email_verified_at' => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->db()->lastInsertId();
    }
}