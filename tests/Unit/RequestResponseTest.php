<?php

declare(strict_types=1);

use BravoPHP\Http\Request;
use BravoPHP\Http\Response;

bravo_test('request reads values and normalizes headers case-insensitively', static function (): void {
    $request = new Request('POST', '/items?id=4', ['id' => 4], ['name' => 'Bravo'], ['content-type' => 'application/json']);
    bravo_assert($request->path() === '/items');
    bravo_assert($request->input('name') === 'Bravo');
    bravo_assert($request->query('id') === 4);
    bravo_assert($request->header('Content-Type') === 'application/json');
});

bravo_test('response serializes JSON and redirects', static function (): void {
    $response = Response::json(['status' => 'ok'], 201);
    bravo_assert($response->status() === 201);
    bravo_assert(json_decode($response->body(), true)['status'] === 'ok');
    bravo_assert(Response::redirect('/login')->headers()['Location'] === '/login');
});
