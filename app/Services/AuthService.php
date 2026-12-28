<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\UserRepository;
use BravoPHP\Auth\AuthManager;
use BravoPHP\Auth\PasswordHasher;

final class AuthService
{
    public function __construct(
        private readonly UserRepository $users,
        private readonly AuthManager $auth,
    ) {
    }

    public function login(string $email, string $password): bool
    {
        $user = $this->users->findByEmail($email);
        if ($user === null || !PasswordHasher::verify($password, (string) $user['password_hash'])) {
            return false;
        }
        $this->auth->login((int) $user['id']);
        return true;
    }

    public function logout(): void
    {
        $this->auth->logout();
    }

    public function userId(): int|string|null
    {
        return $this->auth->id();
    }
}
