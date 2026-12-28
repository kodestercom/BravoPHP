<?php

declare(strict_types=1);

namespace BravoPHP\Log;

use BravoPHP\Contracts\LoggerInterface;
use RuntimeException;

final class FileLogger implements LoggerInterface
{
    public function __construct(private readonly string $file)
    {
    }

    public function log(string $level, string $message, array $context = []): void
    {
        $directory = dirname($this->file);
        if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
            throw new RuntimeException('Unable to create log directory.');
        }
        $line = json_encode([
            'time' => date(DATE_ATOM),
            'level' => strtoupper($level),
            'message' => $message,
            'context' => $context,
        ], JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
        if (!is_string($line) || file_put_contents($this->file, $line . PHP_EOL, FILE_APPEND | LOCK_EX) === false) {
            throw new RuntimeException('Unable to write log entry.');
        }
    }
}
