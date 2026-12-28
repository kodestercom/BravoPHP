<?php

declare(strict_types=1);

namespace BravoPHP\Contracts;

interface RateLimiterInterface
{
    public function allow(string $key, int $limit, int $windowSeconds): bool;
}
