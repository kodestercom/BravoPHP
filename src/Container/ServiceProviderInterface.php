<?php

declare(strict_types=1);

namespace BravoPHP\Container;

interface ServiceProviderInterface
{
    public function register(Container $container): void;
}
