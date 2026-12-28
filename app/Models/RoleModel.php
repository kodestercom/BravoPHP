<?php

declare(strict_types=1);

namespace App\Models;

final class RoleModel extends DefaultModel
{
    protected function table(): string
    {
        return 'roles';
    }
}
