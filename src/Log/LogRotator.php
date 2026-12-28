<?php

declare(strict_types=1);

namespace BravoPHP\Log;

use RuntimeException;

final class LogRotator
{
    public function rotate(string $file, int $maxBytes, int $keep = 5): bool
    {
        if ($maxBytes < 1 || $keep < 1) {
            throw new RuntimeException('Log size and retention must be positive.');
        }
        if (!is_file($file) || filesize($file) < $maxBytes) {
            return false;
        }
        for ($index = $keep; $index >= 1; --$index) {
            $source = $index === 1 ? $file : "{$file}." . ($index - 1);
            $target = "{$file}.{$index}";
            if (is_file($target) && !unlink($target)) {
                throw new RuntimeException("Unable to remove old log: {$target}");
            }
            if (is_file($source) && !rename($source, $target)) {
                throw new RuntimeException("Unable to rotate log: {$source}");
            }
        }
        return true;
    }
}
