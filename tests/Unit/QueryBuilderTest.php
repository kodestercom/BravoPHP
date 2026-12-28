<?php

declare(strict_types=1);

use BravoPHP\Database\Connection;
use BravoPHP\Database\QueryBuilder;

bravo_test('query builder binds values and rejects unsafe identifiers and directions', static function (): void {
    if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
        return;
    }
    $connection = new Connection('sqlite::memory:');
    $connection->pdo()->exec('CREATE TABLE users (id INTEGER PRIMARY KEY, name TEXT NOT NULL)');
    $connection->execute('INSERT INTO users (name) VALUES (:name)', ['name' => 'Ada']);
    $user = (new QueryBuilder($connection, 'users'))
        ->select(['id', 'name'])
        ->where('name', '=', 'Ada')
        ->first();
    bravo_assert($user['name'] === 'Ada');
    try {
        new QueryBuilder($connection, 'users; DROP TABLE users');
        bravo_assert(false);
    } catch (InvalidArgumentException) {
        bravo_assert(true);
    }
    try {
        (new QueryBuilder($connection, 'users'))->orderBy('name', 'SIDEWAYS');
        bravo_assert(false);
    } catch (InvalidArgumentException) {
        bravo_assert(true);
    }
});

bravo_test('migrator applies the schema once inside an in-memory SQLite database', static function (): void {
    if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
        return;
    }
    $connection = new Connection('sqlite::memory:');
    $migrator = new BravoPHP\Database\Migrator($connection, dirname(__DIR__, 2) . '/database/migrations');
    $first = $migrator->migrate();
    $second = $migrator->migrate();
    bravo_assert(count($first) === 5 && $second === []);
});
