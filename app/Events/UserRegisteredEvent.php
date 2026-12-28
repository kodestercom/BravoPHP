<?php

declare(strict_types=1);

namespace App\Events;

use App\DTO\UserDTO;

final class UserRegisteredEvent
{
    public function __construct(public readonly UserDTO $user)
    {
    }
}
