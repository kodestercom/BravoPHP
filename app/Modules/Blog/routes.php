<?php

declare(strict_types=1);

use App\Modules\Blog\Controllers\PostController;
use BravoPHP\Routing\Router;

return static function (Router $router, PostController $posts): void {
    $router->group('/blog', static function (Router $routes) use ($posts): void {
        $routes->get('/', [$posts, 'index']);
    });
};
