<?php

declare(strict_types=1);

namespace App\Bootstrap;

use BravoPHP\Container\Container;
use BravoPHP\Container\ServiceProviderInterface;
use BravoPHP\Database\ConnectionManager;

final class ServiceProvider implements ServiceProviderInterface
{
    public function __construct(private readonly array $databaseConfig)
    {
    }

    public function register(Container $container): void
    {
        $container->instance(ConnectionManager::class, new ConnectionManager($this->databaseConfig));
    }
}
