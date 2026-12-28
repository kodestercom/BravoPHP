<?php

declare(strict_types=1);

namespace BravoPHP\Cache;

final class TemplateCache
{
    public function __construct(private readonly CacheInterface $cache)
    {
    }

    public function get(string $templatePath, int $modifiedAt): ?string
    {
        $value = $this->cache->get($templatePath . ':' . $modifiedAt);
        return is_string($value) ? $value : null;
    }

    public function set(string $templatePath, int $modifiedAt, string $compiled): void
    {
        $this->cache->set($templatePath . ':' . $modifiedAt, $compiled);
    }
}
