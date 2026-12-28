<?php

declare(strict_types=1);

namespace BravoPHP\Security;

final class Sanitizer
{
    public static function html(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function plainText(string $value): string
    {
        return trim(strip_tags($value));
    }
}
