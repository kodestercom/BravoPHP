<?php

declare(strict_types=1);

namespace BravoPHP\Routing;

final class RouteGroup
{
    public function __construct(private readonly Router $router, private readonly string $prefix)
    {
    }

    public function register(callable $routes): void
    {
        $this->router->group($this->prefix, $routes);
    }
}
