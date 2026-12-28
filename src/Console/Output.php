<?php

declare(strict_types=1);

namespace BravoPHP\Console;

final class Output
{
    public function line(string $message = ''): void
    {
        fwrite(STDOUT, $message . PHP_EOL);
    }

    public function error(string $message): void
    {
        fwrite(STDERR, $message . PHP_EOL);
    }

    public function success(string $message): void
    {
        $this->line(Color::green($message));
    }
}
