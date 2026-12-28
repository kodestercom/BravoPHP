<?php

declare(strict_types=1);

namespace BravoPHP\Container;

use Closure;
use ReflectionClass;
use ReflectionNamedType;

final class Container
{
    /** @var array<string, Closure(self): mixed> */
    private array $bindings = [];

    /** @var array<string, mixed> */
    private array $instances = [];

    /** @var array<string, true> */
    private array $resolving = [];

    public function bind(string $id, callable $factory): void
    {
        $this->bindings[$id] = Closure::fromCallable($factory);
        unset($this->instances[$id]);
    }

    public function instance(string $id, mixed $value): void
    {
        $this->instances[$id] = $value;
    }

    public function register(ServiceProviderInterface $provider): void
    {
        $provider->register($this);
    }

    public function get(string $id): mixed
    {
        if (array_key_exists($id, $this->instances)) {
            return $this->instances[$id];
        }

        if (isset($this->resolving[$id])) {
            throw new ContainerException("Circular dependency while resolving {$id}.");
        }

        if (isset($this->bindings[$id])) {
            $this->resolving[$id] = true;
            try {
                return ($this->bindings[$id])($this);
            } finally {
                unset($this->resolving[$id]);
            }
        }

        if (!class_exists($id)) {
            throw new NotFoundException("No binding or class found for {$id}.");
        }

        $this->resolving[$id] = true;
        try {
            $reflection = new ReflectionClass($id);
            if (!$reflection->isInstantiable()) {
                throw new ContainerException("Class {$id} is not instantiable.");
            }
            $constructor = $reflection->getConstructor();
            if ($constructor === null || $constructor->getNumberOfParameters() === 0) {
                return $reflection->newInstance();
            }

            $arguments = [];
            foreach ($constructor->getParameters() as $parameter) {
                $type = $parameter->getType();
                if ($type instanceof ReflectionNamedType && !$type->isBuiltin()) {
                    $arguments[] = $this->get($type->getName());
                    continue;
                }
                if ($parameter->isDefaultValueAvailable()) {
                    $arguments[] = $parameter->getDefaultValue();
                    continue;
                }
                throw new ContainerException(
                    "Cannot resolve parameter \${$parameter->getName()} for {$id}."
                );
            }
            return $reflection->newInstanceArgs($arguments);
        } finally {
            unset($this->resolving[$id]);
        }
    }
}
