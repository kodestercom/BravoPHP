<?php

declare(strict_types=1);

namespace BravoPHP\Console;

final class Input
{
    /** @param list<string> $arguments */
    public function __construct(private readonly array $arguments)
    {
    }

    public function command(): string
    {
        return $this->arguments[0] ?? 'help';
    }

    /** @return list<string> */
    public function positional(): array
    {
        return array_values(array_filter(
            array_slice($this->arguments, 1),
            static fn (string $argument): bool => !str_starts_with($argument, '--'),
        ));
    }

    public function option(string $name, ?string $default = null): ?string
    {
        $prefix = '--' . $name . '=';
        foreach ($this->arguments as $argument) {
            if (str_starts_with($argument, $prefix)) {
                return substr($argument, strlen($prefix));
            }
            if ($argument === '--' . $name) {
                return 'true';
            }
        }
        return $default;
    }
}
