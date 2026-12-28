<?php

declare(strict_types=1);

use BravoPHP\Bootstrap\WebBootstrap;
use BravoPHP\Http\Request;

bravo_test('web app serves branded home and 404 response', static function (): void {
    $app = WebBootstrap::create(dirname(__DIR__, 2));
    $home = $app->handle(new Request('GET', '/'));
    bravo_assert($home->status() === 200);
    bravo_assert(str_contains($home->body(), 'BravoPHP'));
    bravo_assert($app->handle(new Request('GET', '/not-found'))->status() === 404);
});
