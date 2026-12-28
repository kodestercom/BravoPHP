<?php

declare(strict_types=1);

namespace App\Bootstrap\Services;

interface RequestIdInterface
{
    public function current(): string;
}
