<?php

declare(strict_types=1);

use App\Controllers\Admin\DashboardController;
use App\Repositories\UserRepository;
use BravoPHP\Application;
use BravoPHP\Auth\AuthManager;
use BravoPHP\Config\Config;
use BravoPHP\Database\ConnectionManager;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;
use BravoPHP\Http\SessionManager;

return static function (Application $app): void {
    $app->router()->get('/admin', static function (Request $request) use ($app): Response {
        $settings = Config::fromDirectory($app->basePath('config'));
        $sessionSettings = $settings->get('session', []);
        $session = new SessionManager(
            (string) ($sessionSettings['name'] ?? 'BRAVOPHPSESSID'),
            (int) ($sessionSettings['lifetime'] ?? 0),
            (string) ($sessionSettings['same_site'] ?? 'Lax'),
            $sessionSettings['secure'] ?? 'auto',
            (array) ($sessionSettings['trusted_proxies'] ?? []),
            (bool) ($sessionSettings['http_only'] ?? true),
            $request->server(),
        );
        $auth = new AuthManager($session);
        if (!$auth->check()) {
            return Response::text('Unauthorized', 401);
        }
        $connections = Config::fromDirectory($app->basePath('config'))->get('database.connections');
        $users = new UserRepository((new ConnectionManager($connections))->connection());
        $user = $users->find((int) $auth->id());
        if (($user['role'] ?? null) !== 'admin') {
            return Response::text('Forbidden', 403);
        }
        return (new DashboardController())->index($request);
    });
};
