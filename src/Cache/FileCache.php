<?php

declare(strict_types=1);

namespace BravoPHP\Cache;

use RuntimeException;

final class FileCache implements CacheInterface
{
    public function __construct(private readonly string $directory)
    {
        if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
            throw new RuntimeException("Unable to create cache directory: {$directory}");
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $file = $this->path($key);
        if (!is_file($file)) {
            return $default;
        }
        $contents = file_get_contents($file);
        if (!is_string($contents)) {
            throw new RuntimeException("Unable to read cache record: {$file}");
        }
        $record = @unserialize($contents, ['allowed_classes' => false]);
        if (!is_array($record) || !array_key_exists('value', $record)
            || !isset($record['expires']) || !is_int($record['expires'])) {
            throw new RuntimeException("Cache record is corrupt: {$file}");
        }
        if ($record['expires'] !== 0 && $record['expires'] <= time()) {
            $this->delete($key);
            return $default;
        }
        return $record['value'];
    }

    public function set(string $key, mixed $value, int $ttlSeconds = 0): void
    {
        if ($ttlSeconds < 0) {
            throw new \InvalidArgumentException('Cache TTL cannot be negative.');
        }
        $this->assertCacheable($value);
        $record = serialize([
            'expires' => $ttlSeconds > 0 ? time() + $ttlSeconds : 0,
            'value' => $value,
        ]);
        $temporary = $this->path($key) . '.' . bin2hex(random_bytes(6)) . '.tmp';
        if (file_put_contents($temporary, $record, LOCK_EX) === false
            || !rename($temporary, $this->path($key))) {
            @unlink($temporary);
            throw new RuntimeException('Unable to write cache record.');
        }
    }

    private function assertCacheable(mixed $value): void
    {
        if (is_object($value) || is_resource($value)) {
            throw new \InvalidArgumentException('File cache values must contain only scalar or array data.');
        }
        if (is_array($value)) {
            foreach ($value as $item) {
                $this->assertCacheable($item);
            }
        }
    }

    public function delete(string $key): void
    {
        $path = $this->path($key);
        if (is_file($path) && !unlink($path)) {
            throw new RuntimeException('Unable to delete cache record.');
        }
    }

    public function clear(): void
    {
        foreach (glob($this->directory . DIRECTORY_SEPARATOR . '*.cache') ?: [] as $file) {
            if (!unlink($file)) {
                throw new RuntimeException("Unable to delete cache file: {$file}");
            }
        }
    }

    private function path(string $key): string
    {
        return rtrim($this->directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR
            . hash('sha256', $key) . '.cache';
    }
}
