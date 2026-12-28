<?php

declare(strict_types=1);

foreach ([
    __DIR__ . '/Application.php',
    __DIR__ . '/Http/Request.php',
    __DIR__ . '/Http/Response.php',
    __DIR__ . '/Routing/Router.php',
    __DIR__ . '/Routing/Route.php',
    __DIR__ . '/Routing/RouteCompiler.php',
] as $file) {
    if (is_file($file)) {
        require_once $file;
    }
}
