<?php

declare(strict_types=1);

namespace BravoPHP\Database;

use RuntimeException;

final class ConnectionManager
{
    /** @var array<string, Connection> */
    private array $connections = [];

    /** @param array<string, array{dsn: string, username?: string|null, password?: string|null}> $config */
    public function __construct(private readonly array $config)
    {
    }

    public function connection(string $name = 'default'): Connection
    {
        if (isset($this->connections[$name])) {
            return $this->connections[$name];
        }
        $settings = $this->config[$name] ?? null;
        if (!is_array($settings) || !isset($settings['dsn'])) {
            throw new RuntimeException("Database connection is not configured: {$name}");
        }
        return $this->connections[$name] = new Connection(
            $settings['dsn'],
            $settings['username'] ?? null,
            $settings['password'] ?? null,
        );
    }
}
