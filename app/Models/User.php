<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    private PDO $database;

    public function __construct()
    {
        $this->database = Database::connection();
    }

    public function findActiveByEmail(string $email): ?array
    {
        $statement = $this->database->prepare(
            'SELECT id_user, name, email, password FROM `user` WHERE email = :email AND ativo = 1 LIMIT 1'
        );

        $statement->execute(['email' => mb_strtolower(trim($email))]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public function emailExists(string $email): bool
    {
        $statement = $this->database->prepare('SELECT COUNT(*) FROM `user` WHERE email = :email');
        $statement->execute(['email' => mb_strtolower(trim($email))]);
        return (int) $statement->fetchColumn() > 0;
    }

    public function create(string $name, string $email, string $password): int
    {
        $statement = $this->database->prepare(
            'INSERT INTO `user` (name, email, password, created_at, update_at, ativo)
             VALUES (:name, :email, :password, NOW(), NOW(), 1)'
        );
        
        $statement->execute([
            'name' => trim($name),
            'email' => mb_strtolower(trim($email)),
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return (int) $this->database->lastInsertId();
    }
}
