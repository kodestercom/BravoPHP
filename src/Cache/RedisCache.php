<?php

declare(strict_types=1);

namespace BravoPHP\Cache;

use InvalidArgumentException;
use Redis;
use RuntimeException;

final class RedisCache implements CacheInterface
{
    public function __construct(
        private readonly Redis $redis,
        private readonly string $prefix = 'bravophp:cache:',
    ) {
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $raw = $this->redis->get($this->prefix . $key);
        if ($raw === false || !is_string($raw)) {
            return $default;
        }

        $decoded = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $default;
        }

        return $decoded;
    }

    public function set(string $key, mixed $value, int $ttlSeconds = 0): void
    {
        if ($ttlSeconds < 0) {
            throw new InvalidArgumentException('Cache TTL cannot be negative.');
        }

        $encoded = json_encode($value);
        if ($encoded === false) {
            throw new RuntimeException('Unable to encode cache value as JSON.');
        }

        $prefixedKey = $this->prefix . $key;
        if ($ttlSeconds > 0) {
            $this->redis->setex($prefixedKey, $ttlSeconds, $encoded);
            return;
        }

        $this->redis->set($prefixedKey, $encoded);
    }

    public function delete(string $key): void
    {
        $this->redis->del($this->prefix . $key);
    }

    public function clear(): void
    {
        $keys = $this->redis->keys($this->prefix . '*');
        if (is_array($keys) && $keys !== []) {
            $this->redis->del($keys);
        }
    }
}
