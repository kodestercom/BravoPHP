<?php

declare(strict_types=1);

namespace App\Controllers\Auth;

use App\Services\AuthService;
use App\Services\UserService;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;
use BravoPHP\Security\CsrfGuard;

final class AuthController
{
    public function __construct(
        private readonly AuthService $auth,
        private readonly UserService $users,
        private readonly CsrfGuard $csrf,
    ) {
    }

    public function loginForm(Request $request, array $params = []): Response
    {
        $token = htmlspecialchars($this->csrf->token(), ENT_QUOTES, 'UTF-8');
        return new Response('<form method="post"><input type="hidden" name="_token" value="' . $token . '">'
            . '<label>Email <input name="email" type="email" required></label>'
            . '<label>Password <input name="password" type="password" required></label>'
            . '<button>Sign in</button></form>');
    }

    public function registerForm(Request $request, array $params = []): Response
    {
        $token = htmlspecialchars($this->csrf->token(), ENT_QUOTES, 'UTF-8');
        return new Response('<form method="post"><input type="hidden" name="_token" value="' . $token . '">'
            . '<label>Name <input name="name" required></label>'
            . '<label>Email <input name="email" type="email" required></label>'
            . '<label>Password <input name="password" type="password" minlength="10" required></label>'
            . '<label>Confirm password <input name="password_confirmation" type="password" required></label>'
            . '<button>Create account</button></form>');
    }

    public function login(Request $request, array $params = []): Response
    {
        if (!$this->auth->login((string) $request->input('email', ''), (string) $request->input('password', ''))) {
            return Response::text('Invalid email or password', 401);
        }
        return Response::redirect('/admin');
    }

    public function register(Request $request, array $params = []): Response
    {
        $result = $this->users->register($request->allInput());
        if (isset($result['errors'])) {
            return Response::json(['errors' => $result['errors']], 422);
        }
        return Response::json(['user' => $result['user']?->toArray()], 201);
    }

    public function logout(Request $request, array $params = []): Response
    {
        $this->auth->logout();
        return Response::redirect('/');
    }
}
