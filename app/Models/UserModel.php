<?php

declare(strict_types=1);

namespace App\Models;

final class UserModel extends DefaultModel
{
    protected function table(): string
    {
        return 'users';
    }
}
