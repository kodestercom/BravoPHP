<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\DTO\UserDTO;
use App\Repositories\UserRepository;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;

final class UserApiController
{
    public function __construct(private readonly UserRepository $users)
    {
    }

    public function show(Request $request, array $params): Response
    {
        $user = $this->users->find((int) ($params['id'] ?? 0));
        return $user === null
            ? Response::json(['error' => 'User not found'], 404)
            : Response::json(['data' => UserDTO::fromRow($user)->toArray()]);
    }

    public function index(Request $request, array $params = []): Response
    {
        return Response::json(['data' => array_map(
            static fn (array $row): array => UserDTO::fromRow($row)->toArray(),
            $this->users->all(),
        )]);
    }
}
