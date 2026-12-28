<?php

declare(strict_types=1);

namespace Database\Seeders;

use BravoPHP\Auth\PasswordHasher;
use PDO;

final class AdminUserSeeder
{
    public function run(PDO $pdo): void
    {
        $email = getenv('ADMIN_EMAIL') ?: 'admin@example.test';
        $exists = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $exists->execute(['email' => $email]);
        if ($exists->fetchColumn() !== false) {
            return;
        }
        $password = getenv('ADMIN_PASSWORD');
        if (!is_string($password) || strlen($password) < 16) {
            throw new \RuntimeException('Set ADMIN_PASSWORD to a unique value of at least 16 characters before seeding.');
        }
        $statement = $pdo->prepare(
            'INSERT INTO users (name, email, password_hash, role_id, created_at)
             VALUES (:name, :email, :password, (SELECT id FROM roles WHERE name = :role), :created_at)'
        );
        $statement->execute([
            'name' => 'Administrator',
            'email' => $email,
            'password' => PasswordHasher::hash($password),
            'role' => 'admin',
            'created_at' => date(DATE_ATOM),
        ]);
    }
}
