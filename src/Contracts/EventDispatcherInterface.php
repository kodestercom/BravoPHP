<?php

declare(strict_types=1);

namespace BravoPHP\Contracts;

interface EventDispatcherInterface
{
    public function listen(string $event, callable $listener): void;

    public function dispatch(object $event): void;
}
