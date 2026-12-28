<?php

declare(strict_types=1);

namespace App\Commands\Demo;

use BravoPHP\Base\BaseTask;

final class HelloCommand extends BaseTask
{
    public function run(array $arguments): int
    {
        fwrite(STDOUT, 'Hello, ' . ($arguments[0] ?? 'BravoPHP') . '!' . PHP_EOL);
        return 0;
    }
}
