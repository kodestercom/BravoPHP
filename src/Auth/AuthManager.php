<?php

declare(strict_types=1);

namespace BravoPHP\Auth;

use BravoPHP\Http\SessionManager;

final class AuthManager
{
    public function __construct(private readonly SessionManager $session)
    {
    }

    public function login(int|string $userId): void
    {
        $this->session->regenerate();
        $this->session->put('_auth_user', (string) $userId);
    }

    public function id(): int|string|null
    {
        return $this->session->get('_auth_user');
    }

    public function check(): bool
    {
        return $this->id() !== null;
    }

    public function logout(): void
    {
        $this->session->forget('_auth_user');
        $this->session->regenerate();
    }
}
