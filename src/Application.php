<?php

declare(strict_types=1);

namespace BravoPHP;

use BravoPHP\Contracts\MiddlewareInterface;
use BravoPHP\Container\Container;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;
use BravoPHP\Routing\Router;
use Throwable;

final class Application
{
    private Router $router;
    private Container $container;
    /** @var list<MiddlewareInterface> */
    private array $middleware = [];

    public function __construct(private readonly string $basePath)
    {
        $this->router = new Router();
        $this->container = new Container();
    }

    public function router(): Router
    {
        return $this->router;
    }

    public function container(): Container
    {
        return $this->container;
    }

    public function use(MiddlewareInterface $middleware): self
    {
        $this->middleware[] = $middleware;
        return $this;
    }

    public function basePath(string $path = ''): string
    {
        return rtrim($this->basePath, DIRECTORY_SEPARATOR)
            . ($path === '' ? '' : DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR));
    }

    public function handle(?Request $request = null): Response
    {
        $core = fn (Request $current): Response => $this->router->dispatch($current);
        $pipeline = array_reduce(
            array_reverse($this->middleware),
            static fn (callable $next, MiddlewareInterface $middleware): callable =>
                static fn (Request $current): Response => $middleware->process($current, $next),
            $core,
        );

        try {
            $request ??= Request::fromGlobals();
            return $pipeline($request);
        } catch (\BravoPHP\Http\BadRequestException) {
            return Response::text('Bad Request', 400);
        } catch (Throwable $exception) {
            if (($_ENV['APP_DEBUG'] ?? 'false') === 'true') {
                return Response::text($exception::class . ': ' . $exception->getMessage(), 500);
            }
            return Response::text('Internal Server Error', 500);
        }
    }
}
