<?php

declare(strict_types=1);

use BravoPHP\Auth\JwtManager;
use BravoPHP\Security\Encrypter;
use BravoPHP\Security\Sanitizer;

bravo_test('encrypter round-trips data and rejects tampering', static function (): void {
    $encrypter = new Encrypter(str_repeat('a', 32));
    $payload = $encrypter->encrypt('secret');
    bravo_assert($encrypter->decrypt($payload) === 'secret');
    try {
        $encrypter->decrypt(substr($payload, 0, -2) . 'aa');
        bravo_assert(false);
    } catch (RuntimeException) {
        bravo_assert(true);
    }
});

bravo_test('JWT signs claims and rejects altered signature', static function (): void {
    $jwt = new JwtManager(str_repeat('s', 48));
    $token = $jwt->issue(['sub' => '17']);
    bravo_assert($jwt->verify($token)['sub'] === '17');
    $parts = explode('.', $token);
    $parts[2] = str_repeat('A', strlen($parts[2]));
    try {
        $jwt->verify(implode('.', $parts));
        bravo_assert(false);
    } catch (RuntimeException) {
        bravo_assert(true);
    }
});

bravo_test('sanitizer escapes markup', static function (): void {
    bravo_assert(Sanitizer::html('<script>') === '&lt;script&gt;');
});
