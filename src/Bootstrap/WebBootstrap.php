<?php

declare(strict_types=1);

namespace BravoPHP\Bootstrap;

use App\Middlewares\SecurityHeadersMiddleware;
use BravoPHP\Application;
use BravoPHP\Config\Config;
use BravoPHP\Support\Env;

final class WebBootstrap
{
    public static function create(string $root): Application
    {
        if (is_file($root . '/.env')) {
            Env::load($root . '/.env');
        }
        $config = Config::fromDirectory($root . '/config');
        date_default_timezone_set((string) $config->get('system.timezone', 'UTC'));
        $app = new Application($root);
        $app->use(new SecurityHeadersMiddleware());
        $routes = require $root . '/routes/web.php';
        $routes($app);
        return $app;
    }
}
