<?php

declare(strict_types=1);

use BravoPHP\Database\Connection;
use BravoPHP\Database\Migrator;
use BravoPHP\Queue\DatabaseQueue;

bravo_test('database queue persists and deletes a migrated job', static function (): void {
    if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
        return;
    }
    $connection = new Connection('sqlite::memory:');
    (new Migrator($connection, dirname(__DIR__, 2) . '/database/migrations'))->migrate();
    $queue = new DatabaseQueue($connection);
    $id = $queue->push('test', ['message' => 'hello']);
    $job = $queue->pop();
    bravo_assert($job !== null && $job['id'] === $id && $job['payload']['message'] === 'hello');
    $queue->delete($id);
    bravo_assert($queue->pop() === null);
});
