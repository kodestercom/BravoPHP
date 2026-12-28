<?php

declare(strict_types=1);

namespace App\Middlewares;

use BravoPHP\Base\BaseMiddleware;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;
use RuntimeException;

final class CorsMiddleware extends BaseMiddleware
{
    /** @param list<string> $allowedOrigins
     *  @param list<string> $allowedMethods
     *  @param list<string> $allowedHeaders
     */
    public function __construct(
        private readonly array $allowedOrigins,
        private readonly array $allowedMethods = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
        private readonly array $allowedHeaders = ['Content-Type', 'Authorization', 'X-CSRF-Token'],
    )
    {
        foreach ($allowedOrigins as $origin) {
            if ($origin === '*' && count($allowedOrigins) > 1) {
                throw new RuntimeException('Wildcard CORS origin cannot be mixed with explicit origins.');
            }
        }
    }

    public function process(Request $request, callable $next): Response
    {
        $origin = $request->header('Origin');
        if ($origin === null || (!in_array('*', $this->allowedOrigins, true)
            && !in_array($origin, $this->allowedOrigins, true))) {
            return $next($request);
        }
        $corsHeaders = [
            'Access-Control-Allow-Origin' => in_array('*', $this->allowedOrigins, true) ? '*' : $origin,
            'Vary' => 'Origin',
        ];
        if ($request->method() === 'OPTIONS') {
            $corsHeaders['Access-Control-Allow-Methods'] = implode(', ', $this->allowedMethods);
            $corsHeaders['Access-Control-Allow-Headers'] = implode(', ', $this->allowedHeaders);
            return new Response('', 204, $corsHeaders);
        }
        $response = $next($request);
        return new Response($response->body(), $response->status(), $response->headers() + $corsHeaders);
    }
}
