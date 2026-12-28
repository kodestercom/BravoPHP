<?php

declare(strict_types=1);

return [
    'timezone' => $_ENV['APP_TIMEZONE'] ?? 'UTC',
    'locale' => $_ENV['APP_LOCALE'] ?? 'en',
    'supported_locales' => ['en', 'id'],
];
