<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Repositories\UserRepository;
use BravoPHP\Auth\JwtManager;
use BravoPHP\Auth\PasswordHasher;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;

final class AuthApiController
{
    public function __construct(
        private readonly UserRepository $users,
        private readonly JwtManager $tokens,
    ) {
    }

    public function token(Request $request, array $params = []): Response
    {
        $user = $this->users->findByEmail((string) $request->input('email', ''));
        if ($user === null || !PasswordHasher::verify(
            (string) $request->input('password', ''),
            (string) $user['password_hash'],
        )) {
            return Response::json(['error' => 'Invalid credentials'], 401);
        }
        $token = $this->tokens->issue(['sub' => (string) $user['id']]);
        return Response::json(['access_token' => $token, 'token_type' => 'Bearer']);
    }
}
