<?php

declare(strict_types=1);

namespace BravoPHP\Support;

final class Str
{
    public static function slug(string $value): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
        return trim($value, '-');
    }

    public static function random(int $length = 32): string
    {
        if ($length < 1 || $length > 4096) {
            throw new \InvalidArgumentException('Random string length is out of range.');
        }
        return substr(bin2hex(random_bytes((int) ceil($length / 2))), 0, $length);
    }
}
