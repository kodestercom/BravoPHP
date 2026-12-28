<?php

declare(strict_types=1);

use BravoPHP\Http\Request;
use BravoPHP\Http\Response;
use BravoPHP\Routing\Router;

bravo_test('router matches named parameters and groups', static function (): void {
    $router = new Router();
    $router->group('/api/v1', static function (Router $routes): void {
        $routes->get('/users/{id}', static fn (Request $request, array $params): Response =>
            Response::json(['id' => $params['id']]));
    });
    $response = $router->dispatch(new Request('GET', '/api/v1/users/42'));
    bravo_assert($response->status() === 200);
    bravo_assert(json_decode($response->body(), true)['id'] === '42');
});

bravo_test('router handles methods, HEAD, and missing routes', static function (): void {
    $router = new Router();
    $router->get('/ok', static fn (): string => 'visible');
    bravo_assert($router->dispatch(new Request('POST', '/ok'))->status() === 404);
    $head = $router->dispatch(new Request('HEAD', '/ok'));
    bravo_assert($head->status() === 200 && $head->body() === '');
});
