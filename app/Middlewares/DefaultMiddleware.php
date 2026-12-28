<?php

declare(strict_types=1);

namespace App\Middlewares;

use BravoPHP\Base\BaseMiddleware;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;

final class DefaultMiddleware extends BaseMiddleware
{
    public function process(Request $request, callable $next): Response
    {
        return $next($request);
    }
}
