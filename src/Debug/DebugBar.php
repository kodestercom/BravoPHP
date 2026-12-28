<?php

declare(strict_types=1);

namespace BravoPHP\Debug;

final class DebugBar
{
    public function __construct(private readonly Profiler $profiler)
    {
    }

    public function render(): string
    {
        $metrics = $this->profiler->metrics();
        return '<aside class="bravo-debugbar">BravoPHP '
            . htmlspecialchars((string) $metrics['elapsed_ms'], ENT_QUOTES, 'UTF-8')
            . ' ms · ' . number_format($metrics['memory_bytes']) . ' bytes</aside>';
    }
}
