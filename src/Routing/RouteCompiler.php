<?php

declare(strict_types=1);

namespace BravoPHP\Routing;

final class RouteCompiler
{
    /** @param list<string> $keys */
    public function compile(string $path, array &$keys): string
    {
        $quoted = preg_quote($path, '~');
        $regex = preg_replace_callback(
            '/\\\\\{([A-Za-z_][A-Za-z0-9_]*)\\\\\}/',
            static function (array $matches) use (&$keys): string {
                $keys[] = $matches[1];
                return '([^/]+)';
            },
            $quoted,
        );
        return '~^' . $regex . '/?$~';
    }
}
