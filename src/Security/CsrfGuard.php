<?php

declare(strict_types=1);

namespace BravoPHP\Security;

use BravoPHP\Http\SessionManager;

final class CsrfGuard
{
    public function __construct(private readonly SessionManager $session)
    {
    }

    public function token(): string
    {
        $token = $this->session->get('_csrf_token');
        if (!is_string($token) || strlen($token) !== 64) {
            $token = bin2hex(random_bytes(32));
            $this->session->put('_csrf_token', $token);
        }
        return $token;
    }

    public function verify(?string $provided): bool
    {
        return is_string($provided) && hash_equals($this->token(), $provided);
    }
}
