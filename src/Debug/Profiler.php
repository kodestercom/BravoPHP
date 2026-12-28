<?php

declare(strict_types=1);

namespace BravoPHP\Debug;

final class Profiler
{
    private float $startedAt;
    private int $memoryAtStart;

    public function __construct()
    {
        $this->startedAt = microtime(true);
        $this->memoryAtStart = memory_get_usage(true);
    }

    /** @return array{elapsed_ms: float, memory_bytes: int, peak_bytes: int} */
    public function metrics(): array
    {
        return [
            'elapsed_ms' => round((microtime(true) - $this->startedAt) * 1000, 3),
            'memory_bytes' => memory_get_usage(true) - $this->memoryAtStart,
            'peak_bytes' => memory_get_peak_usage(true),
        ];
    }
}
