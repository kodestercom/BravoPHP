<?php

declare(strict_types=1);

namespace BravoPHP\Routing;

use BravoPHP\Http\Request;
use BravoPHP\Http\Response;

final class Router
{
    /** @var list<Route> */
    private array $routes = [];
    private string $prefix = '';
    private RouteCompiler $compiler;

    public function __construct()
    {
        $this->compiler = new RouteCompiler();
    }

    public function get(string $path, callable $handler): self
    {
        return $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): self
    {
        return $this->add('POST', $path, $handler);
    }

    public function put(string $path, callable $handler): self
    {
        return $this->add('PUT', $path, $handler);
    }

    public function delete(string $path, callable $handler): self
    {
        return $this->add('DELETE', $path, $handler);
    }

    public function add(string $method, string $path, callable $handler): self
    {
        $fullPath = '/' . trim($this->prefix . '/' . trim($path, '/'), '/');
        $this->routes[] = new Route(strtoupper($method), $fullPath, $handler, $this->compiler);
        return $this;
    }

    public function group(string $prefix, callable $register): self
    {
        $previous = $this->prefix;
        $this->prefix .= '/' . trim($prefix, '/');
        try {
            $register($this);
        } finally {
            $this->prefix = $previous;
        }
        return $this;
    }

    public function dispatch(Request $request): Response
    {
        foreach ($this->routes as $route) {
            $params = $route->match($request);
            if ($params === null) {
                continue;
            }
            $response = $route->run($request, $params);
            return $request->method() === 'HEAD'
                ? new Response('', $response->status(), $response->headers())
                : $response;
        }
        return Response::text('Not Found', 404);
    }

    /** @return list<array{method: string, path: string}> */
    public function routes(): array
    {
        return array_map(
            static fn (Route $route): array => ['method' => $route->method(), 'path' => $route->path()],
            $this->routes,
        );
    }
}
