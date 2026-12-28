<?php

declare(strict_types=1);

use BravoPHP\Database\Connection;
use BravoPHP\Database\Migrator;
use BravoPHP\Security\DatabaseRateLimiter;

bravo_test('database rate limiter shares atomic limits across instances', static function (): void {
    if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
        return;
    }

    $connection = new Connection('sqlite::memory:');
    (new Migrator($connection, dirname(__DIR__, 2) . '/database/migrations'))->migrate();
    $first = new DatabaseRateLimiter($connection);
    $second = new DatabaseRateLimiter($connection);

    bravo_assert($first->allow('shared-client', 2, 60));
    bravo_assert($second->allow('shared-client', 2, 60));
    bravo_assert(!$first->allow('shared-client', 2, 60));
    bravo_assert($second->allow('another-client', 2, 60));
});
