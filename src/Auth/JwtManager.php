<?php

declare(strict_types=1);

namespace BravoPHP\Auth;

use RuntimeException;

final class JwtManager
{
    public function __construct(private readonly string $secret)
    {
        if (strlen($secret) < 32) {
            throw new RuntimeException('JWT secret must be at least 32 bytes.');
        }
    }

    /** @param array<string, mixed> $claims */
    public function issue(array $claims, int $lifetimeSeconds = 3600): string
    {
        if ($lifetimeSeconds < 1) {
            throw new RuntimeException('JWT lifetime must be positive.');
        }
        $claims['iat'] = time();
        $claims['exp'] = time() + $lifetimeSeconds;
        $header = self::encode(json_encode(['typ' => 'JWT', 'alg' => 'HS256'], JSON_THROW_ON_ERROR));
        $payload = self::encode(json_encode($claims, JSON_THROW_ON_ERROR));
        $unsigned = $header . '.' . $payload;
        return $unsigned . '.' . self::encode(hash_hmac('sha256', $unsigned, $this->secret, true));
    }

    /** @return array<string, mixed> */
    public function verify(string $token): array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            throw new RuntimeException('Malformed JWT.');
        }
        [$header, $payload, $signature] = $parts;
        $decodedHeader = json_decode(self::decode($header), true);
        if (!is_array($decodedHeader) || ($decodedHeader['alg'] ?? null) !== 'HS256') {
            throw new RuntimeException('Unsupported JWT algorithm.');
        }
        $expected = hash_hmac('sha256', $header . '.' . $payload, $this->secret, true);
        if (!hash_equals($expected, self::decode($signature))) {
            throw new RuntimeException('JWT signature verification failed.');
        }
        $claims = json_decode(self::decode($payload), true);
        if (!is_array($claims) || !isset($claims['exp']) || (int) $claims['exp'] <= time()) {
            throw new RuntimeException('JWT is invalid or expired.');
        }
        return $claims;
    }

    private static function encode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private static function decode(string $value): string
    {
        $decoded = base64_decode(strtr($value, '-_', '+/'), true);
        if (!is_string($decoded)) {
            throw new RuntimeException('Invalid base64url value.');
        }
        return $decoded;
    }
}
