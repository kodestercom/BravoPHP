<?php

declare(strict_types=1);

use BravoPHP\Bootstrap\WebBootstrap;
use BravoPHP\Http\Request;

bravo_test('API health endpoint responds without a database connection', static function (): void {
    $app = WebBootstrap::create(dirname(__DIR__, 2));
    $response = $app->handle(new Request('GET', '/api/v1/health'));
    bravo_assert($response->status() === 200);
    bravo_assert(json_decode($response->body(), true)['status'] === 'ok');
});
