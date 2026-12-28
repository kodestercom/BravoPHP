<?php

declare(strict_types=1);

namespace App\Middlewares;

use BravoPHP\Base\BaseMiddleware;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;
use BravoPHP\Security\CsrfGuard;

final class CsrfMiddleware extends BaseMiddleware
{
    public function __construct(private readonly CsrfGuard $csrf)
    {
    }

    public function process(Request $request, callable $next): Response
    {
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)
            && !$this->csrf->verify((string) $request->input('_token', $request->header('X-CSRF-Token')))) {
            return Response::text('CSRF token mismatch', 419);
        }
        return $next($request);
    }
}
