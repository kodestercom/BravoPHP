<?php

declare(strict_types=1);

namespace BravoPHP\Tests;

use BravoPHP\Http\Request;
use BravoPHP\Http\Response;
use BravoPHP\Routing\Router;
use PHPUnit\Framework\TestCase;

final class CoreTest extends TestCase
{
    public function testRouterResolvesPathParameters(): void
    {
        $router = new Router();
        $router->get('/hello/{name}', static fn (Request $request, array $params): Response =>
            Response::json(['name' => $params['name']]));

        $response = $router->dispatch(new Request('GET', '/hello/Ada'));
        self::assertSame(200, $response->status());
        self::assertSame('Ada', json_decode($response->body(), true)['name']);
    }

    public function testUnknownRouteReturnsNotFound(): void
    {
        self::assertSame(404, (new Router())->dispatch(new Request('GET', '/unknown'))->status());
    }
}
