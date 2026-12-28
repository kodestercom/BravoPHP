<?php

declare(strict_types=1);

namespace BravoPHP\Bootstrap;

use BravoPHP\Console\ConsoleKernel;
use BravoPHP\Support\Env;

final class ConsoleBootstrap
{
    public static function run(string $root, array $arguments): int
    {
        if (is_file($root . '/.env')) {
            Env::load($root . '/.env');
        }
        return (new ConsoleKernel($root))->run($arguments);
    }
}
