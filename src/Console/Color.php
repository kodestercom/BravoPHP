<?php

declare(strict_types=1);

namespace BravoPHP\Console;

final class Color
{
    public static function green(string $text): string
    {
        return self::enabled() ? "\033[32m{$text}\033[0m" : $text;
    }

    public static function red(string $text): string
    {
        return self::enabled() ? "\033[31m{$text}\033[0m" : $text;
    }

    private static function enabled(): bool
    {
        return function_exists('stream_isatty') && stream_isatty(STDOUT)
            && getenv('NO_COLOR') === false;
    }
}
