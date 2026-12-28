<?php

declare(strict_types=1);

namespace App\Bootstrap\Services;

final class RequestIdService implements RequestIdInterface
{
    private string $id;

    public function __construct()
    {
        $this->id = bin2hex(random_bytes(12));
    }

    public function current(): string
    {
        return $this->id;
    }
}
