<?php

declare(strict_types=1);

namespace App\Middlewares;

use BravoPHP\Base\BaseMiddleware;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;
use BravoPHP\Contracts\RateLimiterInterface;

final class RateLimitMiddleware extends BaseMiddleware
{
    public function __construct(
        private readonly RateLimiterInterface $limiter,
        private readonly int $limit = 60,
        private readonly int $windowSeconds = 60,
    ) {
    }

    public function process(Request $request, callable $next): Response
    {
        $ip = (string) ($request->server()['REMOTE_ADDR'] ?? 'unknown');
        return $this->limiter->allow($ip, $this->limit, $this->windowSeconds)
            ? $next($request)
            : Response::text('Too Many Requests', 429);
    }
}
