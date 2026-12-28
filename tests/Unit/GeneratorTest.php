<?php

declare(strict_types=1);

use BravoPHP\Console\Generator;

bravo_test('generator creates namespaced files and refuses overwrite', static function (): void {
    $root = sys_get_temp_dir() . '/bravo-generator-' . bin2hex(random_bytes(5));
    mkdir($root . '/resources/stubs', 0750, true);
    mkdir($root . '/app', 0750, true);
    foreach (['controller.stub', 'module.stub', 'migration.stub'] as $stub) {
        copy(dirname(__DIR__, 2) . '/resources/stubs/' . $stub, $root . '/resources/stubs/' . $stub);
    }
    try {
        $generator = new Generator($root);
        $controller = $generator->make('controller', 'Api/HealthController');
        $contents = file_get_contents($controller);
        bravo_assert(str_contains((string) $contents, 'namespace App\\Controllers\\Api;'));
        try {
            $generator->make('controller', 'Api/HealthController');
            bravo_assert(false, 'Generator must not overwrite files.');
        } catch (RuntimeException) {
            bravo_assert(true);
        }
        $migration = $generator->make('migration', 'create_events_table');
        bravo_assert(is_file($migration));
    } finally {
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST,
        );
        foreach ($files as $file) {
            $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }
        rmdir($root);
    }
});
