<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Modules\Blog\Controllers\PostController;
use App\Modules\Blog\Models\PostModel;
use BravoPHP\Application;
use BravoPHP\Config\Config;
use BravoPHP\Database\ConnectionManager;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;
use BravoPHP\View\View;

return static function (Application $app): void {
    $controller = new HomeController(new View($app->basePath('resources/views')));
    $app->router()->get('/', [$controller, 'index']);
    $app->router()->get('/hello/{name}', [$controller, 'hello']);
    $app->router()->get('/api/health', [$controller, 'health']);
    $app->router()->get('/blog', static function (Request $request) use ($app): Response {
        $settings = Config::fromDirectory($app->basePath('config'));
        $connection = (new ConnectionManager($settings->get('database.connections')))->connection();
        return (new PostController(new PostModel($connection)))->index($request);
    });
    $authRoutes = require __DIR__ . '/auth.php';
    $authRoutes($app);
    $adminRoutes = require __DIR__ . '/admin.php';
    $adminRoutes($app);
    $apiRoutes = require __DIR__ . '/api.php';
    $apiRoutes($app);
};
