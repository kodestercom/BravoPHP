<?php

declare(strict_types=1);

namespace BravoPHP\Support;

use Countable;
use IteratorAggregate;
use ArrayIterator;
use Traversable;

/** @implements IteratorAggregate<int|string, mixed> */
final class Collection implements IteratorAggregate, Countable
{
    public function __construct(private array $items = [])
    {
    }

    public function map(callable $callback): self
    {
        return new self(array_map($callback, $this->items));
    }

    public function filter(?callable $callback = null): self
    {
        return new self(array_filter($this->items, $callback));
    }

    public function values(): self
    {
        return new self(array_values($this->items));
    }

    public function all(): array
    {
        return $this->items;
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->items);
    }
}
