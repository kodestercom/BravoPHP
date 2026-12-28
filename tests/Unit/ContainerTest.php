<?php

declare(strict_types=1);

use BravoPHP\Container\Container;
use BravoPHP\Container\ContainerException;
use BravoPHP\Container\NotFoundException;

bravo_test('container builds constructor dependencies and reports missing classes', static function (): void {
    $container = new Container();
    $value = $container->get(BravoPHP\Support\Date::class);
    bravo_assert($value instanceof BravoPHP\Support\Date);
    try {
        $container->get('MissingBravoService');
        bravo_assert(false, 'Expected missing binding exception.');
    } catch (NotFoundException) {
        bravo_assert(true);
    }
});

bravo_test('container detects cycles in factories and autowired classes', static function (): void {
    $container = new Container();
    $container->bind('first', static fn (Container $c): mixed => $c->get('second'));
    $container->bind('second', static fn (Container $c): mixed => $c->get('first'));
    try {
        $container->get('first');
        bravo_assert(false, 'Expected circular dependency error.');
    } catch (ContainerException) {
        bravo_assert(true);
    }
});
