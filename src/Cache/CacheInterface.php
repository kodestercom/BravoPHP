<?php

declare(strict_types=1);

namespace BravoPHP\Cache;

interface CacheInterface
{
    public function get(string $key, mixed $default = null): mixed;

    public function set(string $key, mixed $value, int $ttlSeconds = 0): void;

    public function delete(string $key): void;

    public function clear(): void;
}
