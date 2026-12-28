<?php

declare(strict_types=1);

namespace App\Bootstrap;

use App\Bootstrap\Services\RequestIdInterface;
use App\Bootstrap\Services\RequestIdService;
use BravoPHP\Container\Container;

final class ContainerFactory
{
    public static function create(): Container
    {
        $container = new Container();
        $container->bind(RequestIdInterface::class, static fn (): RequestIdService => new RequestIdService());
        return $container;
    }
}
