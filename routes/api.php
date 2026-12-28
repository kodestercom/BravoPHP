<?php

declare(strict_types=1);

use App\Controllers\Api\V1\AuthApiController;
use App\Controllers\Api\V1\HealthApiController;
use App\Controllers\Api\V1\UserApiController;
use App\Bootstrap\RateLimiterFactory;
use App\Repositories\UserRepository;
use BravoPHP\Application;
use BravoPHP\Auth\JwtManager;
use BravoPHP\Config\Config;
use BravoPHP\Database\ConnectionManager;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;
use App\Middlewares\RateLimitMiddleware;

return static function (Application $app): void {
    $settings = Config::fromDirectory($app->basePath('config'));
    $secret = (string) $settings->get('auth.jwt_secret', '');
    $rateLimit = $settings->get('auth.rate_limit', []);
    $tokenLimiter = new RateLimitMiddleware(
        RateLimiterFactory::create(
            $rateLimit,
            $app->basePath('storage/rate-limits'),
            new ConnectionManager($settings->get('database.connections')),
        ),
        (int) ($rateLimit['requests'] ?? 10),
        (int) ($rateLimit['window_seconds'] ?? 60),
    );
    $app->router()->get('/api/v1/health', new HealthApiController());
    $app->router()->post('/api/v1/auth/token', static function (Request $request) use ($settings, $secret, $tokenLimiter): Response {
        return $tokenLimiter->process($request, static function (Request $limitedRequest) use ($settings, $secret): Response {
            $database = new ConnectionManager($settings->get('database.connections'));
            $controller = new AuthApiController(
                new UserRepository($database->connection()),
                new JwtManager($secret),
            );
            return $controller->token($limitedRequest);
        });
    });
    $app->router()->get('/api/v1/users/{id}', static function (Request $request, array $params) use ($settings, $secret): Response {
        $authorization = (string) $request->header('Authorization', '');
        if (!str_starts_with($authorization, 'Bearer ')) {
            return Response::json(['error' => 'Unauthorized'], 401);
        }
        try {
            $claims = (new JwtManager($secret))->verify(substr($authorization, 7));
        } catch (\RuntimeException) {
            return Response::json(['error' => 'Unauthorized'], 401);
        }
        if ((string) ($claims['sub'] ?? '') !== (string) ($params['id'] ?? '')) {
            return Response::json(['error' => 'Forbidden'], 403);
        }
        $database = new ConnectionManager($settings->get('database.connections'));
        return (new UserApiController(new UserRepository($database->connection())))->show($request, $params);
    });
};
