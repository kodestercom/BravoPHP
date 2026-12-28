<?php

declare(strict_types=1);

namespace App\Modules\Blog\Models;

use BravoPHP\Base\BaseModel;

final class PostModel extends BaseModel
{
    protected function table(): string
    {
        return 'posts';
    }

    public function published(): array
    {
        return $this->query()->where('status', '=', 'published')->orderBy('created_at', 'DESC')->get();
    }
}
