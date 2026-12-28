<?php

declare(strict_types=1);

use App\Repositories\UserRepository;
use App\Services\AuthService;
use App\Services\UserService;
use BravoPHP\Application;
use BravoPHP\Auth\AuthManager;
use BravoPHP\Config\Config;
use BravoPHP\Database\ConnectionManager;
use BravoPHP\Events\EventDispatcher;
use BravoPHP\Http\Request;
use BravoPHP\Http\SessionManager;
use BravoPHP\Security\CsrfGuard;
use App\Middlewares\RateLimitMiddleware;
use App\Controllers\Auth\AuthController;
use App\Bootstrap\EventRegistry;
use App\Bootstrap\RateLimiterFactory;
use App\Listeners\SendWelcomeNotificationListener;
use BravoPHP\Queue\FileQueue;

return static function (Application $app): void {
    $settings = Config::fromDirectory($app->basePath('config'));
    $sessionSettings = $settings->get('session', []);
    $trustedProxies = (array) ($sessionSettings['trusted_proxies'] ?? []);
    $sessionFactory = static function (Request $request) use ($sessionSettings, $trustedProxies): SessionManager {
        return new SessionManager(
            (string) ($sessionSettings['name'] ?? 'BRAVOPHPSESSID'),
            (int) ($sessionSettings['lifetime'] ?? 0),
            (string) ($sessionSettings['same_site'] ?? 'Lax'),
            $sessionSettings['secure'] ?? 'auto',
            $trustedProxies,
            (bool) ($sessionSettings['http_only'] ?? true),
            $request->server(),
        );
    };
    $rateLimit = $settings->get('auth.rate_limit', []);
    $limiter = new RateLimitMiddleware(
        RateLimiterFactory::create(
            $rateLimit,
            $app->basePath('storage/rate-limits'),
            new ConnectionManager($settings->get('database.connections')),
        ),
        (int) ($rateLimit['requests'] ?? 10),
        (int) ($rateLimit['window_seconds'] ?? 60),
    );
    $rateLimited = static function (callable $handler) use ($limiter): \Closure {
        return static fn (Request $request) =>
            $limiter->process($request, static fn (Request $limitedRequest) => $handler($limitedRequest));
    };

    $controller = static function (Request $request) use ($app, $sessionFactory): array {
        $sessionManager = $sessionFactory($request);
        $database = Config::fromDirectory($app->basePath('config'))->get('database.connections');
        $connection = (new ConnectionManager($database))->connection();
        $users = new UserRepository($connection);
        $auth = new AuthService($users, new AuthManager($sessionManager));
        $events = new EventDispatcher();
        $queueDirectory = (string) Config::fromDirectory($app->basePath('config'))->get(
            'queue.directory',
            $app->basePath('storage/queue'),
        );
        $listener = new SendWelcomeNotificationListener(new FileQueue($queueDirectory));
        EventRegistry::register($events, $listener);
        $service = new UserService($users, $events);
        return new AuthController($auth, $service, new CsrfGuard($sessionManager));
    };

    $app->router()->get('/login', static function (Request $request) use ($controller) {
        return $controller($request)->loginForm($request);
    });
    $app->router()->post('/login', $rateLimited(static function (Request $request) use ($controller, $sessionFactory) {
        $csrf = new CsrfGuard($sessionFactory($request));
        if (!$csrf->verify((string) $request->input('_token', ''))) {
            return \BravoPHP\Http\Response::text('CSRF token mismatch', 419);
        }
        return $controller($request)->login($request);
    }));
    $app->router()->get('/register', static function (Request $request) use ($controller) {
        return $controller($request)->registerForm($request);
    });
    $app->router()->post('/register', $rateLimited(static function (Request $request) use ($controller, $sessionFactory) {
        $csrf = new CsrfGuard($sessionFactory($request));
        if (!$csrf->verify((string) $request->input('_token', ''))) {
            return \BravoPHP\Http\Response::text('CSRF token mismatch', 419);
        }
        return $controller($request)->register($request);
    }));
    $app->router()->post('/logout', static function (Request $request) use ($controller, $sessionFactory) {
        $csrf = new CsrfGuard($sessionFactory($request));
        if (!$csrf->verify((string) $request->input('_token', ''))) {
            return \BravoPHP\Http\Response::text('CSRF token mismatch', 419);
        }
        return $controller($request)->logout($request);
    });
};
