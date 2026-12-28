<?php

declare(strict_types=1);

return static function (PDO $pdo): void {
    $pdo->exec('CREATE TABLE bravo_rate_limits (
        rate_key VARCHAR(64) PRIMARY KEY,
        window_started BIGINT NOT NULL,
        request_count INTEGER NOT NULL
    )');
};
