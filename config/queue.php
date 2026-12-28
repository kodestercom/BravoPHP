<?php

declare(strict_types=1);

return [
    'driver' => 'file',
    'directory' => dirname(__DIR__) . '/storage/queue',
    'sleep_seconds' => 2,
];
