<?php

declare(strict_types=1);

use BravoPHP\Cache\FileCache;
use BravoPHP\Security\RateLimiter;

bravo_test('file cache rejects negative TTL and rate limiter applies exact limit', static function (): void {
    $directory = sys_get_temp_dir() . '/bravo-rate-' . bin2hex(random_bytes(5));
    try {
        $cache = new FileCache($directory . '/cache');
        try {
            $cache->set('bad', 'value', -1);
            bravo_assert(false, 'Negative TTL must be rejected.');
        } catch (InvalidArgumentException) {
            bravo_assert(true);
        }
        $limiter = new RateLimiter($directory . '/limits');
        bravo_assert($limiter->allow('client-a', 2, 60));
        bravo_assert($limiter->allow('client-a', 2, 60));
        bravo_assert(!$limiter->allow('client-a', 2, 60));
    } finally {
        foreach (glob($directory . '/cache/*') ?: [] as $file) {
            unlink($file);
        }
        foreach (glob($directory . '/limits/*') ?: [] as $file) {
            unlink($file);
        }
        @rmdir($directory . '/cache');
        @rmdir($directory . '/limits');
        @rmdir($directory);
    }
});
