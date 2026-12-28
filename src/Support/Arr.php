<?php

declare(strict_types=1);

namespace BravoPHP\Support;

final class Arr
{
    public static function get(array $array, string $key, mixed $default = null): mixed
    {
        $value = $array;
        foreach (explode('.', $key) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }
        return $value;
    }

    public static function only(array $array, array $keys): array
    {
        return array_intersect_key($array, array_flip($keys));
    }
}
