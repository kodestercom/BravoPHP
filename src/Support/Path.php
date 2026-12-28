<?php

declare(strict_types=1);

namespace BravoPHP\Support;

use RuntimeException;

final class Path
{
    public static function within(string $base, string $relative): string
    {
        if (str_contains($relative, "\0")) {
            throw new RuntimeException('Path contains a null byte.');
        }
        $root = realpath($base);
        $target = realpath(rtrim($base, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $relative);
        if ($root === false || $target === false
            || ($target !== $root && !str_starts_with($target, $root . DIRECTORY_SEPARATOR))) {
            throw new RuntimeException('Resolved path is outside the configured base directory.');
        }
        return $target;
    }
}
