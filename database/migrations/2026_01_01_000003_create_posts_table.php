<?php

declare(strict_types=1);

return static function (PDO $pdo): void {
    $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    $id = $driver === 'mysql' ? 'BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $pdo->exec("CREATE TABLE posts (
        id {$id},
        title VARCHAR(180) NOT NULL,
        slug VARCHAR(200) NOT NULL UNIQUE,
        excerpt TEXT NOT NULL,
        body TEXT NOT NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'draft',
        created_at VARCHAR(40) NOT NULL
    )");
};
