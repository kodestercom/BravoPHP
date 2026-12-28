<?php

declare(strict_types=1);

$vendorAutoload = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($vendorAutoload)) {
    require $vendorAutoload;
} else {
    require dirname(__DIR__) . '/src/Autoloader.php';
    \BravoPHP\Autoloader::register([
        'BravoPHP\\' => dirname(__DIR__) . '/src',
        'App\\' => dirname(__DIR__) . '/app',
        'Database\\Seeders\\' => dirname(__DIR__) . '/database/seeders',
    ]);
    require_once dirname(__DIR__) . '/src/Support/helpers.php';
    if (is_file(dirname(__DIR__) . '/app/Helpers/app_helpers.php')) {
        require_once dirname(__DIR__) . '/app/Helpers/app_helpers.php';
    }
}

$GLOBALS['bravo_tests'] = [];

function bravo_test(string $name, callable $test): void
{
    $GLOBALS['bravo_tests'][$name] = $test;
}

function bravo_assert(bool $condition, string $message = 'Assertion failed'): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}
