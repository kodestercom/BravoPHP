<?php

declare(strict_types=1);

use BravoPHP\Security\RateLimiter;

bravo_test('rate limiter rejects requests after the configured limit', static function (): void {
    $directory = sys_get_temp_dir() . '/bravo-rate-limit-' . bin2hex(random_bytes(5));
    $limiter = new RateLimiter($directory);
    try {
        bravo_assert($limiter->allow('login:test-client', 2, 60));
        bravo_assert($limiter->allow('login:test-client', 2, 60));
        bravo_assert(!$limiter->allow('login:test-client', 2, 60));
        bravo_assert($limiter->allow('login:other-client', 2, 60));
    } finally {
        foreach (glob($directory . '/*') ?: [] as $file) {
            unlink($file);
        }
        rmdir($directory);
    }
});
