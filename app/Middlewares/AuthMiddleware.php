<?php

declare(strict_types=1);

namespace App\Middlewares;

use BravoPHP\Auth\AuthManager;
use BravoPHP\Base\BaseMiddleware;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;

final class AuthMiddleware extends BaseMiddleware
{
    public function __construct(private readonly AuthManager $auth)
    {
    }

    public function process(Request $request, callable $next): Response
    {
        return $this->auth->check() ? $next($request) : Response::text('Unauthorized', 401);
    }
}
