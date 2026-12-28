<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\UserDTO;
use App\Events\UserRegisteredEvent;
use App\Repositories\UserRepository;
use BravoPHP\Auth\PasswordHasher;
use BravoPHP\Events\EventDispatcher;
use BravoPHP\Validation\Validator;

final class UserService
{
    public function __construct(
        private readonly UserRepository $users,
        private readonly EventDispatcher $events,
    ) {
    }

    /** @return array{user?: UserDTO, errors?: array<string, list<string>>} */
    public function register(array $input): array
    {
        $validator = new Validator($input, [
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:254',
            'password' => 'required|string|min:10|confirmed',
        ]);
        if (!$validator->passes()) {
            return ['errors' => $validator->errors()];
        }
        if ($this->users->findByEmail((string) $input['email']) !== null) {
            return ['errors' => ['email' => ['This email address is already registered.']]];
        }
        $id = $this->users->create(
            (string) $input['name'],
            (string) $input['email'],
            PasswordHasher::hash((string) $input['password']),
        );
        $user = new UserDTO($id, (string) $input['name'], (string) $input['email']);
        $this->events->dispatch(new UserRegisteredEvent($user));
        return ['user' => $user];
    }
}
