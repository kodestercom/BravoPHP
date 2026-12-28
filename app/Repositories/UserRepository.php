<?php

declare(strict_types=1);

namespace App\Repositories;

use BravoPHP\Database\Connection;

final class UserRepository
{
    public function __construct(private readonly Connection $connection)
    {
    }

    public function findByEmail(string $email): ?array
    {
        $row = $this->connection->execute(
            'SELECT id, name, email, password_hash, role_id FROM users WHERE email = :email LIMIT 1',
            ['email' => $email],
        )->fetch();
        return is_array($row) ? $row : null;
    }

    public function find(int $id): ?array
    {
        $row = $this->connection->execute(
            'SELECT users.id, users.name, users.email, roles.name AS role
             FROM users LEFT JOIN roles ON roles.id = users.role_id WHERE users.id = :id LIMIT 1',
            ['id' => $id],
        )->fetch();
        return is_array($row) ? $row : null;
    }

    public function all(int $limit = 50): array
    {
        $limit = max(1, min(100, $limit));
        return $this->connection->execute(
            'SELECT users.id, users.name, users.email, roles.name AS role
             FROM users LEFT JOIN roles ON roles.id = users.role_id ORDER BY users.id DESC LIMIT ' . $limit,
        )->fetchAll();
    }

    public function create(string $name, string $email, string $passwordHash): int
    {
        $this->connection->execute(
            'INSERT INTO users (name, email, password_hash, role_id, created_at)
             VALUES (:name, :email, :password_hash, (SELECT id FROM roles WHERE name = :role), :created_at)',
            [
                'name' => $name,
                'email' => $email,
                'password_hash' => $passwordHash,
                'role' => 'user',
                'created_at' => date(DATE_ATOM),
            ],
        );
        return (int) $this->connection->pdo()->lastInsertId();
    }
}
