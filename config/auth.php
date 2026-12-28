<?php

declare(strict_types=1);

return [
    'session_name' => 'BRAVOPHPSESSID',
    'session_lifetime' => 0,
    'password_min_length' => 10,
    'jwt_secret' => $_ENV['JWT_SECRET'] ?? '',
    'jwt_lifetime' => 3600,
    'rate_limit' => [
        'driver' => (($_ENV['RATE_LIMIT_DRIVER'] ?? '') !== '')
            ? $_ENV['RATE_LIMIT_DRIVER']
            : ((($_ENV['APP_ENV'] ?? 'local') === 'production') ? 'database' : 'file'),
        'requests' => 10,
        'window_seconds' => 60,
    ],
];
