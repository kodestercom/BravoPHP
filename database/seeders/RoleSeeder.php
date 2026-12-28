<?php

declare(strict_types=1);

namespace Database\Seeders;

use PDO;

final class RoleSeeder
{
    public function run(PDO $pdo): void
    {
        $exists = $pdo->prepare('SELECT id FROM roles WHERE name = :name');
        $statement = $pdo->prepare('INSERT INTO roles (name) VALUES (:name)');
        foreach (['admin', 'user'] as $name) {
            $exists->execute(['name' => $name]);
            if ($exists->fetchColumn() !== false) {
                continue;
            }
            $statement->execute(['name' => $name]);
        }
    }
}
