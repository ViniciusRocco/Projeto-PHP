<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Services\CommissionCalculator;
use PDO;
use Throwable;

class Service
{
    private PDO $database;

    public function __construct()
    {
        $this->database = Database::connection();
    }

    public function filtered(array $filters): array

    {

        $conditions = [];
        $parameters = [];

        if ($filters['description'] !== '') {
            $conditions[] = 's.description LIKE :description';
            $parameters['description'] = '%' . $filters['description'] . '%';
        }

        if ($filters['user'] !== '') {
            $conditions[] = 'u.name LIKE :user_name';
            $parameters['user_name'] = '%' . $filters['user'] . '%';
        }

        if ($filters['status'] === 'pending') {
            $conditions[] = 's.finished_at IS NULL';
        } elseif ($filters['status'] === 'finished') {
            $conditions[] = 's.finished_at IS NOT NULL';
        }

        if ($filters['start_date'] !== '') {
            $conditions[] = 'DATE(s.created_at) >= :start_date';
            $parameters['start_date'] = $filters['start_date'];
        }

        if ($filters['end_date'] !== '') {
            $conditions[] = 'DATE(s.created_at) <= :end_date';
            $parameters['end_date'] = $filters['end_date'];
        }

        $where = '';
        if ($conditions) {
            $where = 'WHERE ' . implode(' AND ', $conditions);
        }

        $sql = "SELECT s.*, u.name AS user_name, u.email AS user_email
                FROM service s
                INNER JOIN `user` u ON u.id_user = s.user_id_user
                {$where}
                ORDER BY s.created_at DESC, s.id_service DESC";
        $statement = $this->database->prepare($sql);
        $statement->execute($parameters);

        return $statement->fetchAll();

    }

    public function recentByUser(int $userId, int $limit = 5): array
    {
        $statement = $this->database->prepare(
            'SELECT id_service, description, created_at, finished_at
             FROM service
             WHERE user_id_user = :user_id
             ORDER BY created_at DESC, id_service DESC
             LIMIT ' . max(1, $limit)
        );

        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function pendingByUser(int $userId, int $limit = 5): array
    {
        $statement = $this->database->prepare(
            'SELECT id_service, description, created_at
             FROM service
             WHERE user_id_user = :user_id AND finished_at IS NULL
             ORDER BY created_at DESC, id_service DESC
             LIMIT ' . max(1, $limit)
        );

        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function totalByUser(int $userId): float
    {
        $statement = $this->database->prepare(
            'SELECT COALESCE(SUM(price), 0) FROM service WHERE user_id_user = :user_id'
        );

        $statement->execute(['user_id' => $userId]);
        return (float) $statement->fetchColumn();
    }

    public function find(int $id): ?array
    {
        $statement = $this->database->prepare(
            'SELECT s.*, u.name AS user_name, u.email AS user_email
             FROM service s
             INNER JOIN `user` u ON u.id_user = s.user_id_user
             WHERE s.id_service = :id
             LIMIT 1'
        );

        $statement->execute(['id' => $id]);
        $service = $statement->fetch();
        if (!$service) {
            return null;
        }

        return $service;
    }

    public function create(string $description, float $price, int $userId): int
    {
        $statement = $this->database->prepare(
            'INSERT INTO service
                (description, price, created_at, update_at, finished_at, commission_user, user_id_user)
             VALUES (:description, :price, NOW(), NOW(), NULL, NULL, :user_id)'
        );

        $statement->execute([
            'description' => trim($description),
            'price' => $price,
            'user_id' => $userId,
        ]);

        return (int) $this->database->lastInsertId();
    }

    public function update(int $id, string $description, float $price): bool
    {
        $statement = $this->database->prepare(
            'UPDATE service
             SET description = :description, price = :price, update_at = NOW()
             WHERE id_service = :id AND finished_at IS NULL'
        );

        $statement->execute([
            'id' => $id,
            'description' => trim($description),
            'price' => $price,
        ]);

        return $statement->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $statement = $this->database->prepare('DELETE FROM service WHERE id_service = :id');
        $statement->execute(['id' => $id]);
        return $statement->rowCount() > 0;
    }

    public function finish(int $id): ?array
    {

        $this->database->beginTransaction();

        try {
            $statement = $this->database->prepare(
                'SELECT s.*, u.name AS user_name, u.email AS user_email
                 FROM service s
                 INNER JOIN `user` u ON u.id_user = s.user_id_user
                 WHERE s.id_service = :id
                 FOR UPDATE'
            );

            $statement->execute(['id' => $id]);
            $service = $statement->fetch();

            if (!$service || $service['finished_at'] !== null) {
                $this->database->rollBack();
                return null;
            }

            $commission = CommissionCalculator::calculate((float) $service['price']);
            $update = $this->database->prepare(
                'UPDATE service
                 SET finished_at = NOW(), commission_user = :commission, update_at = NOW()
                 WHERE id_service = :id AND finished_at IS NULL'
            );

            $update->execute(['commission' => $commission, 'id' => $id]);
            $this->database->commit();

            $service['commission_user'] = $commission;
            $service['finished_at'] = date('Y-m-d H:i:s');
            return $service;

        } catch (Throwable $exception) {
            if ($this->database->inTransaction()) {
                $this->database->rollBack();
            }
            
            throw $exception;
        }
    }
}
