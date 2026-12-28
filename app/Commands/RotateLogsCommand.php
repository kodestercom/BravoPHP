<?php

declare(strict_types=1);

namespace App\Commands;

use BravoPHP\Base\BaseTask;
use BravoPHP\Log\LogRotator;

final class RotateLogsCommand extends BaseTask
{
    public function __construct(private readonly string $logFile)
    {
    }

    public function run(array $arguments): int
    {
        $maxBytes = isset($arguments[0]) ? (int) $arguments[0] : 5_000_000;
        (new LogRotator())->rotate($this->logFile, $maxBytes);
        fwrite(STDOUT, "Log rotation checked.\n");
        return 0;
    }
}
