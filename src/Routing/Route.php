<?php

declare(strict_types=1);

namespace BravoPHP\Routing;

use BravoPHP\Http\Request;
use BravoPHP\Http\Response;
use Closure;

final class Route
{
    private Closure $handler;
    private string $pattern;
    /** @var list<string> */
    private array $keys = [];

    public function __construct(
        private readonly string $method,
        private readonly string $path,
        callable $handler,
        RouteCompiler $compiler,
    ) {
        $this->handler = Closure::fromCallable($handler);
        $this->pattern = $compiler->compile($path, $this->keys);
    }

    public function method(): string
    {
        return $this->method;
    }

    public function path(): string
    {
        return $this->path;
    }

    /** @return array<string, string>|null */
    public function match(Request $request): ?array
    {
        if ($this->method !== $request->method()
            && !($request->method() === 'HEAD' && $this->method === 'GET')) {
            return null;
        }
        if (preg_match($this->pattern, $request->path(), $matches) !== 1) {
            return null;
        }
        array_shift($matches);
        $params = [];
        foreach ($this->keys as $index => $key) {
            $params[$key] = rawurldecode($matches[$index]);
        }
        return $params;
    }

    /** @param array<string, string> $params */
    public function run(Request $request, array $params): Response
    {
        $result = ($this->handler)($request, $params);
        return $result instanceof Response ? $result : new Response((string) $result);
    }
}
