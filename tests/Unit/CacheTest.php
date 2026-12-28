<?php

declare(strict_types=1);

use BravoPHP\Cache\FileCache;

bravo_test('file cache stores typed values, expires, and clears', static function (): void {
    $directory = sys_get_temp_dir() . '/bravo-cache-' . bin2hex(random_bytes(5));
    $cache = new FileCache($directory);
    try {
        $cache->set('sample', ['ok' => true]);
        bravo_assert($cache->get('sample')['ok'] === true);
        $cache->set('expired', 'value', 1);
        usleep(1_100_000);
        bravo_assert($cache->get('expired', 'miss') === 'miss');
        $cache->clear();
        bravo_assert($cache->get('sample') === null);
    } finally {
        $cache->clear();
        rmdir($directory);
    }
});
