<?php

declare(strict_types=1);

return static function (PDO $pdo): void {
    $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    $id = $driver === 'mysql' ? 'BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $roleId = $driver === 'mysql' ? 'BIGINT UNSIGNED' : 'BIGINT';
    $pdo->exec("CREATE TABLE users (
        id {$id},
        name VARCHAR(100) NOT NULL,
        email VARCHAR(254) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role_id {$roleId} NULL,
        created_at VARCHAR(40) NOT NULL,
        FOREIGN KEY (role_id) REFERENCES roles(id)
    )");
};
