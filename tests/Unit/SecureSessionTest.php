<?php

declare(strict_types=1);

use BravoPHP\Http\SessionManager;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;
use App\Middlewares\SecurityHeadersMiddleware;

bravo_test('secure cookie setting respects HTTPS and trusted proxies', static function (): void {
    $previousServer = $_SERVER;
    try {
        $_SERVER = ['REMOTE_ADDR' => '203.0.113.10', 'HTTPS' => 'off'];
        bravo_assert(!SessionManager::resolveSecureCookie('auto', ['127.0.0.1']));

        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        $_SERVER['HTTP_X_FORWARDED_PROTO'] = 'https';
        bravo_assert(SessionManager::resolveSecureCookie('auto', ['127.0.0.1']));

        $_SERVER['REMOTE_ADDR'] = '203.0.113.10';
        $_SERVER['HTTP_X_FORWARDED_PROTO'] = 'https';
        bravo_assert(!SessionManager::resolveSecureCookie('auto', ['127.0.0.1']));

        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        $_SERVER['HTTP_X_FORWARDED_PROTO'] = 'https';
        bravo_assert(SessionManager::resolveSecureCookie('true', ['127.0.0.1']));
        bravo_assert(!SessionManager::resolveSecureCookie('false', ['127.0.0.1']));

        $adapterContext = [
            'remote_addr' => '10.2.3.4',
            'http_x_forwarded_proto' => 'https',
        ];
        bravo_assert(SessionManager::resolveSecureCookie('auto', ['10.0.0.0/8'], $adapterContext));
        bravo_assert(!SessionManager::resolveSecureCookie('auto', ['10.0.0.0/8'], [
            'remote_addr' => '192.0.2.10',
            'http_x_forwarded_proto' => 'https',
        ]));

        $previousSecure = $_ENV['SESSION_SECURE'] ?? null;
        $previousTrusted = $_ENV['TRUSTED_PROXIES'] ?? null;
        try {
            $_ENV['SESSION_SECURE'] = 'auto';
            $_ENV['TRUSTED_PROXIES'] = '10.0.0.0/8';
            $response = (new SecurityHeadersMiddleware())->process(
                new Request('GET', '/', headers: [], server: $adapterContext),
                static fn (): Response => Response::text('ok'),
            );
            bravo_assert(($response->headers()['Strict-Transport-Security'] ?? null)
                === 'max-age=31536000; includeSubDomains');
        } finally {
            if ($previousSecure === null) {
                unset($_ENV['SESSION_SECURE']);
            } else {
                $_ENV['SESSION_SECURE'] = $previousSecure;
            }
            if ($previousTrusted === null) {
                unset($_ENV['TRUSTED_PROXIES']);
            } else {
                $_ENV['TRUSTED_PROXIES'] = $previousTrusted;
            }
        }
    } finally {
        $_SERVER = $previousServer;
    }
});
