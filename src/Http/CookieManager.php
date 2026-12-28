<?php

declare(strict_types=1);

namespace BravoPHP\Http;

use RuntimeException;

final class CookieManager
{
    public static function set(
        string $name,
        string $value,
        int $expires = 0,
        string $sameSite = 'Lax',
        bool $secure = false,
        bool $httpOnly = true,
    ): void {
        if (headers_sent()) {
            throw new RuntimeException('Cookies must be set before output is sent.');
        }
        if (!in_array($sameSite, ['Lax', 'Strict', 'None'], true)) {
            throw new RuntimeException('Cookie SameSite must be Lax, Strict, or None.');
        }
        if ($sameSite === 'None' && !$secure) {
            throw new RuntimeException('SameSite=None cookies must be Secure.');
        }
        if (!setcookie($name, $value, [
            'expires' => $expires,
            'path' => '/',
            'secure' => $secure,
            'httponly' => $httpOnly,
            'samesite' => $sameSite,
        ])) {
            throw new RuntimeException('Unable to set cookie.');
        }
    }

    public static function forget(string $name, bool $secure = false): void
    {
        self::set($name, '', time() - 3600, 'Lax', $secure, true);
    }
}
