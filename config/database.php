<?php

declare(strict_types=1);

$dsn = $_ENV['DB_DSN'] ?? null;
if (is_string($dsn) && str_starts_with($dsn, 'sqlite:')) {
    $sqlitePath = substr($dsn, strlen('sqlite:'));
    if ($sqlitePath !== ':memory:' && !str_starts_with($sqlitePath, '/')) {
        $dsn = 'sqlite:' . dirname(__DIR__) . '/' . ltrim($sqlitePath, '/');
    }
}

return [
    'default' => 'default',
    'connections' => [
        'default' => [
            'dsn' => $dsn ?? 'sqlite:' . dirname(__DIR__) . '/storage/bravophp.sqlite',
            'username' => $_ENV['DB_USERNAME'] ?? null,
            'password' => $_ENV['DB_PASSWORD'] ?? null,
        ],
    ],
];
