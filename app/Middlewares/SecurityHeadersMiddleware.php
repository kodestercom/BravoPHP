<?php

declare(strict_types=1);

namespace App\Middlewares;

use BravoPHP\Base\BaseMiddleware;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;
use BravoPHP\Http\SessionManager;

final class SecurityHeadersMiddleware extends BaseMiddleware
{
    public function process(Request $request, callable $next): Response
    {
        $response = $next($request);
        $headers = $response->headers() + [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'DENY',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
        ];
        $trustedProxies = array_values(array_filter(array_map(
            static fn (string $proxy): string => trim($proxy),
            explode(',', (string) ($_ENV['TRUSTED_PROXIES'] ?? '')),
        )));
        if (SessionManager::resolveSecureCookie(
            $_ENV['SESSION_SECURE'] ?? 'auto',
            $trustedProxies,
            $request->server(),
        )) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
        }
        return new Response($response->body(), $response->status(), $headers);
    }
}
