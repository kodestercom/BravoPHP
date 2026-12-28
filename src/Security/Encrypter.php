<?php

declare(strict_types=1);

namespace BravoPHP\Security;

use RuntimeException;

final class Encrypter
{
    private readonly string $key;

    public function __construct(string $key)
    {
        if (strlen($key) === 64 && ctype_xdigit($key)) {
            $decoded = hex2bin($key);
            $key = $decoded === false ? $key : $decoded;
        }
        if (strlen($key) !== 32) {
            throw new RuntimeException('Encryption key must contain exactly 32 bytes.');
        }
        $this->key = $key;
        if (!in_array('aes-256-gcm', openssl_get_cipher_methods(), true)) {
            throw new RuntimeException('OpenSSL AES-256-GCM support is required.');
        }
    }

    public function encrypt(string $plaintext): string
    {
        $iv = random_bytes(12);
        $tag = '';
        $ciphertext = openssl_encrypt($plaintext, 'aes-256-gcm', $this->key, OPENSSL_RAW_DATA, $iv, $tag);
        if ($ciphertext === false) {
            throw new RuntimeException('Unable to encrypt the value.');
        }
        return rtrim(strtr(base64_encode($iv . $tag . $ciphertext), '+/', '-_'), '=');
    }

    public function decrypt(string $payload): string
    {
        $raw = base64_decode(strtr($payload, '-_', '+/'), true);
        if (!is_string($raw) || strlen($raw) < 28) {
            throw new RuntimeException('Invalid encrypted payload.');
        }
        $plaintext = openssl_decrypt(
            substr($raw, 28),
            'aes-256-gcm',
            $this->key,
            OPENSSL_RAW_DATA,
            substr($raw, 0, 12),
            substr($raw, 12, 16),
        );
        if ($plaintext === false) {
            throw new RuntimeException('Encrypted payload authentication failed.');
        }
        return $plaintext;
    }
}
