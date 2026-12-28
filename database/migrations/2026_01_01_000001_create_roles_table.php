<?php

declare(strict_types=1);

return static function (PDO $pdo): void {
    $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    $id = $driver === 'mysql' ? 'BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $pdo->exec("CREATE TABLE roles (id {$id}, name VARCHAR(50) NOT NULL UNIQUE)");
    $insert = $pdo->prepare('INSERT INTO roles (name) VALUES (:name)');
    foreach (['admin', 'user'] as $name) {
        $insert->execute(['name' => $name]);
    }
};
