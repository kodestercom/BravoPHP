<?php

declare(strict_types=1);

namespace App\Middlewares;

use BravoPHP\Base\BaseMiddleware;
use BravoPHP\Auth\AuthManager;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;
use Closure;

final class RoleMiddleware extends BaseMiddleware
{
    private Closure $roleForUser;

    /** @param callable(int|string): ?string $roleForUser */
    public function __construct(
        private readonly AuthManager $auth,
        callable $roleForUser,
        private readonly string $requiredRole,
    ) {
        $this->roleForUser = Closure::fromCallable($roleForUser);
    }

    public function process(Request $request, callable $next): Response
    {
        $userId = $this->auth->id();
        if ($userId === null || ($this->roleForUser)($userId) !== $this->requiredRole) {
            return Response::text('Forbidden', 403);
        }
        return $next($request);
    }
}
