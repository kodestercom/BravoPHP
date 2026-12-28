<?php

declare(strict_types=1);

return [
    'driver' => 'file',
    'directory' => dirname(__DIR__) . '/storage/cache/data',
    'default_ttl' => 300,
];
