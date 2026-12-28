<?php

declare(strict_types=1);

return [
    'app_key' => $_ENV['APP_KEY'] ?? '',
    'csrf_enabled' => true,
    'rate_limit' => ['requests' => 60, 'window_seconds' => 60],
    'trusted_proxies' => array_values(array_filter(array_map(
        static fn (string $proxy): string => trim($proxy),
        explode(',', (string) ($_ENV['TRUSTED_PROXIES'] ?? '')),
    ))),
];
