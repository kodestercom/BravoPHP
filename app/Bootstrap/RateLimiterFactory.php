<?php

declare(strict_types=1);

namespace App\Bootstrap;

use BravoPHP\Contracts\RateLimiterInterface;
use BravoPHP\Database\ConnectionManager;
use BravoPHP\Security\DatabaseRateLimiter;
use BravoPHP\Security\RateLimiter;
use RuntimeException;

final class RateLimiterFactory
{
    /** @param array<string, mixed> $settings */
    public static function create(array $settings, string $directory, ConnectionManager $connections): RateLimiterInterface
    {
        $driver = (string) ($settings['driver'] ?? 'file');
        return match ($driver) {
            'file' => new RateLimiter($directory),
            'database' => new DatabaseRateLimiter($connections->connection()),
            default => throw new RuntimeException("Unsupported rate-limit driver: {$driver}"),
        };
    }
}
