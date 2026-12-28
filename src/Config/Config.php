<?php

declare(strict_types=1);

namespace BravoPHP\Config;

use RuntimeException;

final class Config
{
    /** @param array<string, mixed> $values */
    public function __construct(private array $values = [])
    {
    }

    public static function fromDirectory(string $directory): self
    {
        $values = [];
        foreach (glob(rtrim($directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . '*.php') ?: [] as $file) {
            $loaded = require $file;
            if (!is_array($loaded)) {
                throw new RuntimeException("Configuration file must return an array: {$file}");
            }
            $values[pathinfo($file, PATHINFO_FILENAME)] = $loaded;
        }
        return new self($values);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->values;
        foreach (explode('.', $key) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }
        return $value;
    }

    public function set(string $key, mixed $value): void
    {
        $segments = explode('.', $key);
        $target = &$this->values;
        foreach ($segments as $segment) {
            if (!isset($target[$segment]) || !is_array($target[$segment])) {
                $target[$segment] = [];
            }
            $target = &$target[$segment];
        }
        $target = $value;
    }
}
