<?php

declare(strict_types=1);

namespace App\Optional\Async;

use BravoPHP\Contracts\AsyncResetInterface;

final class StateResetHook
{
    /** @param list<AsyncResetInterface> $services */
    public function __construct(private readonly array $services)
    {
    }

    public function reset(): void
    {
        foreach ($this->services as $service) {
            $service->reset();
        }
    }
}
