<?php

declare(strict_types=1);

namespace BravoPHP\Bootstrap;

use BravoPHP\Contracts\AsyncResetInterface;

final class AsyncBootstrap
{
    /** @param list<AsyncResetInterface> $resettable */
    public function __construct(private readonly array $resettable)
    {
    }

    public function resetAfterRequest(): void
    {
        foreach ($this->resettable as $service) {
            $service->reset();
        }
    }
}
