<?php

declare(strict_types=1);

return [
    'name' => $_ENV['SESSION_NAME'] ?? 'BRAVOPHPSESSID',
    'lifetime' => 0,
    'same_site' => 'Lax',
    'secure' => $_ENV['SESSION_SECURE'] ?? 'auto',
    'http_only' => true,
    'trusted_proxies' => array_values(array_filter(array_map(
        static fn (string $proxy): string => trim($proxy),
        explode(',', (string) ($_ENV['TRUSTED_PROXIES'] ?? '')),
    ))),
];
