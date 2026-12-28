<?php

declare(strict_types=1);

namespace BravoPHP\Http;

use RuntimeException;

final class SessionManager
{
    public function __construct(
        string $name = 'BRAVOPHPSESSID',
        int $lifetime = 0,
        string $sameSite = 'Lax',
        bool|string $secure = 'auto',
        array $trustedProxies = [],
        bool $httpOnly = true,
        ?array $serverContext = null,
    ) {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        if (!preg_match('/^[A-Za-z0-9_-]{1,64}$/', $name)) {
            throw new RuntimeException('Session name contains invalid characters.');
        }
        if (!in_array($sameSite, ['Lax', 'Strict', 'None'], true)) {
            throw new RuntimeException('Session SameSite must be Lax, Strict, or None.');
        }
        $secureCookie = self::resolveSecureCookie($secure, $trustedProxies, $serverContext);
        if ($sameSite === 'None' && !$secureCookie) {
            throw new RuntimeException('SameSite=None requires a Secure cookie.');
        }
        if (headers_sent()) {
            throw new RuntimeException('Session must be started before output is sent.');
        }
        foreach ([
            'session.use_strict_mode' => '1',
            'session.use_only_cookies' => '1',
            'session.use_trans_sid' => '0',
        ] as $setting => $value) {
            if (ini_set($setting, $value) === false) {
                throw new RuntimeException("Unable to configure {$setting}.");
            }
        }
        session_name($name);
        session_set_cookie_params([
            'lifetime' => $lifetime,
            'path' => '/',
            'secure' => $secureCookie,
            'httponly' => $httpOnly,
            'samesite' => $sameSite,
        ]);
        if (!session_start()) {
            throw new RuntimeException('Unable to start the session.');
        }
    }

    /** @param list<string> $trustedProxies */
    public static function resolveSecureCookie(
        bool|string $setting,
        array $trustedProxies = [],
        ?array $serverContext = null,
    ): bool
    {
        if (is_bool($setting)) {
            return $setting;
        }

        $normalized = strtolower(trim($setting));
        if (in_array($normalized, ['1', 'true', 'yes', 'on'], true)) {
            return true;
        }
        if (in_array($normalized, ['0', 'false', 'no', 'off'], true)) {
            return false;
        }

        $server = $serverContext ?? $_SERVER;
        $https = strtolower((string) ($server['HTTPS'] ?? $server['https'] ?? ''));
        $scheme = strtolower((string) ($server['REQUEST_SCHEME'] ?? $server['request_scheme'] ?? ''));
        $port = (string) ($server['SERVER_PORT'] ?? $server['server_port'] ?? '');
        $directHttps = ($https !== '' && $https !== 'off' && $https !== '0')
            || $scheme === 'https'
            || $port === '443';
        if ($directHttps) {
            return true;
        }

        $remoteAddress = (string) ($server['REMOTE_ADDR'] ?? $server['remote_addr'] ?? '');
        if ($remoteAddress === '' || !self::isTrustedProxy($remoteAddress, $trustedProxies)) {
            return false;
        }

        $forwardedProto = (string) ($server['HTTP_X_FORWARDED_PROTO']
            ?? $server['http_x_forwarded_proto']
            ?? '');
        $firstProto = strtolower(trim(explode(',', $forwardedProto)[0] ?? ''));

        return $firstProto === 'https';
    }

    /** @param list<string> $trustedProxies */
    private static function isTrustedProxy(string $address, array $trustedProxies): bool
    {
        foreach ($trustedProxies as $proxy) {
            $proxy = trim($proxy);
            if ($proxy === '') {
                continue;
            }
            if (!str_contains($proxy, '/')) {
                if (hash_equals($proxy, $address)) {
                    return true;
                }
                continue;
            }

            [$network, $prefix] = explode('/', $proxy, 2);
            if (filter_var($network, FILTER_VALIDATE_IP) === false
                || filter_var($address, FILTER_VALIDATE_IP) === false
                || !ctype_digit($prefix)) {
                continue;
            }
            $prefixLength = (int) $prefix;
            $networkPacked = @inet_pton($network);
            $addressPacked = @inet_pton($address);
            if ($networkPacked === false || $addressPacked === false
                || strlen($networkPacked) !== strlen($addressPacked)) {
                continue;
            }
            $maximum = strlen($networkPacked) * 8;
            if ($prefixLength < 0 || $prefixLength > $maximum) {
                continue;
            }
            $wholeBytes = intdiv($prefixLength, 8);
            $remainingBits = $prefixLength % 8;
            if ($wholeBytes > 0
                && substr($networkPacked, 0, $wholeBytes) !== substr($addressPacked, 0, $wholeBytes)) {
                continue;
            }
            if ($remainingBits === 0) {
                return true;
            }
            $mask = (0xff << (8 - $remainingBits)) & 0xff;
            if ((ord($networkPacked[$wholeBytes]) & $mask)
                === (ord($addressPacked[$wholeBytes]) & $mask)) {
                return true;
            }
        }

        return false;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public function put(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public function regenerate(): void
    {
        if (!session_regenerate_id(true)) {
            throw new RuntimeException('Unable to regenerate the session identifier.');
        }
    }

    public function destroy(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE && !session_destroy()) {
            throw new RuntimeException('Unable to destroy the session.');
        }
    }
}
