<?php

declare(strict_types=1);

namespace BravoPHP\Support;

final class Url
{
    public static function join(string $base, string $path): string
    {
        return rtrim($base, '/') . '/' . ltrim($path, '/');
    }

    public static function query(string $url, array $parameters): string
    {
        $query = http_build_query($parameters);
        return $query === '' ? $url : $url . (str_contains($url, '?') ? '&' : '?') . $query;
    }
}
