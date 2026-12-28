<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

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
