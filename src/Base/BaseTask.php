<?php

declare(strict_types=1);

namespace BravoPHP\Base;

abstract class BaseTask
{
    abstract public function run(array $arguments): int;
}
