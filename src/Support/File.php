<?php

declare(strict_types=1);

namespace BravoPHP\Support;

use RuntimeException;

final class File
{
    public static function read(string $path): string
    {
        $contents = file_get_contents($path);
        if (!is_string($contents)) {
            throw new RuntimeException("Unable to read file: {$path}");
        }
        return $contents;
    }

    public static function write(string $path, string $contents): void
    {
        $directory = dirname($path);
        if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
            throw new RuntimeException("Unable to create directory: {$directory}");
        }
        if (file_put_contents($path, $contents, LOCK_EX) === false) {
            throw new RuntimeException("Unable to write file: {$path}");
        }
    }
}
