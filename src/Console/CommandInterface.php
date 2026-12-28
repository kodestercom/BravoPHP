<?php

declare(strict_types=1);

namespace BravoPHP\Console;

interface CommandInterface
{
    public function name(): string;

    public function execute(Input $input, Output $output): int;
}
