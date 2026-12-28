<?php

declare(strict_types=1);

namespace App\Optional\Shell;

use BravoPHP\Base\BaseTask;

final class ExampleShellCommand extends BaseTask
{
    public function run(array $arguments): int
    {
        fwrite(STDOUT, 'Optional shell command: ' . implode(' ', $arguments) . PHP_EOL);
        return 0;
    }
}
