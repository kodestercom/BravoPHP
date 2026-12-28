<?php

declare(strict_types=1);

return static function (PDO $pdo): void {
    $pdo->exec('CREATE TABLE jobs (
        id VARCHAR(64) PRIMARY KEY,
        type VARCHAR(255) NOT NULL,
        payload TEXT NOT NULL,
        reserved INTEGER NOT NULL DEFAULT 0,
        created_at VARCHAR(40) NOT NULL
    )');
};
