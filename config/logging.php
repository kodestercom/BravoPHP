<?php

declare(strict_types=1);

return [
    'file' => dirname(__DIR__) . '/storage/logs/bravophp.log',
    'level' => $_ENV['LOG_LEVEL'] ?? 'info',
    'max_bytes' => 5000000,
    'keep' => 5,
];
