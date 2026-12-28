<?php

declare(strict_types=1);

namespace App\Commands;

use BravoPHP\Base\BaseTask;

final class DefaultCommand extends BaseTask
{
    public function run(array $arguments): int
    {
        fwrite(STDOUT, "BravoPHP command runner\n");
        return 0;
    }
}
