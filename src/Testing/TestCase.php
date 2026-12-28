<?php

declare(strict_types=1);

namespace BravoPHP\Testing;

use RuntimeException;

abstract class TestCase
{
    protected function assertTrue(bool $condition, string $message = 'Expected true.'): void
    {
        if (!$condition) {
            throw new RuntimeException($message);
        }
    }

    protected function assertSame(mixed $expected, mixed $actual, string $message = ''): void
    {
        if ($expected !== $actual) {
            throw new RuntimeException($message !== '' ? $message : 'Expected values to be identical.');
        }
    }

    protected function assertThrows(callable $callback, string $exceptionClass): void
    {
        try {
            $callback();
        } catch (\Throwable $exception) {
            if ($exception instanceof $exceptionClass) {
                return;
            }
            throw new RuntimeException("Expected {$exceptionClass}, got " . $exception::class . '.');
        }
        throw new RuntimeException("Expected {$exceptionClass} to be thrown.");
    }
}
