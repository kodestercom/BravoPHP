<?php

declare(strict_types=1);

if (!function_exists('bravo_path')) {
    function bravo_path(string $path = ''): string
    {
        $root = defined('BRAVOPHP_ROOT') ? BRAVOPHP_ROOT : dirname(__DIR__, 2);
        return $path === '' ? $root : $root . DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR);
    }
}
