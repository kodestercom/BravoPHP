<?php

declare(strict_types=1);

namespace BravoPHP\View;

use RuntimeException;
use Throwable;

final class View
{
    public function __construct(private readonly string $directory)
    {
    }

    /** @param array<string, mixed> $data */
    public function render(string $name, array $data = []): string
    {
        if (!preg_match('/^[A-Za-z0-9_\/-]+$/', $name)) {
            throw new RuntimeException('Invalid view name.');
        }

        $file = rtrim($this->directory, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $name) . '.php';
        if (!is_file($file)) {
            throw new RuntimeException("View not found: {$name}");
        }

        ob_start();
        try {
            extract($data, EXTR_SKIP);
            require $file;
            return (string) ob_get_clean();
        } catch (Throwable $exception) {
            ob_end_clean();
            throw $exception;
        }
    }

    public function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
