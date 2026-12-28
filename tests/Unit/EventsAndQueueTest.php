<?php

declare(strict_types=1);

use BravoPHP\Events\EventDispatcher;
use BravoPHP\Queue\FileQueue;
use BravoPHP\Queue\QueueWorker;

bravo_test('event dispatcher invokes listeners and file queue acknowledges jobs', static function (): void {
    $events = new EventDispatcher();
    $event = new stdClass();
    $seen = false;
    $events->listen(stdClass::class, static function (object $value) use (&$seen, $event): void {
        $seen = $value === $event;
    });
    $events->dispatch($event);
    bravo_assert($seen);

    $directory = sys_get_temp_dir() . '/bravo-queue-' . bin2hex(random_bytes(5));
    $queue = new FileQueue($directory);
    $done = false;
    try {
        $queue->push('test', ['ok' => true]);
        $worker = new QueueWorker($queue, ['test' => static function (array $payload) use (&$done): void {
            $done = $payload['ok'];
        }]);
        bravo_assert($worker->runOnce() && $done);
        bravo_assert(!$worker->runOnce());
    } finally {
        foreach (glob($directory . '/*.json') ?: [] as $file) {
            unlink($file);
        }
        foreach (glob($directory . '/processing/*.json') ?: [] as $file) {
            unlink($file);
        }
        @rmdir($directory . '/processing');
        @rmdir($directory);
    }
});
