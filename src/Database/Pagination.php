<?php

declare(strict_types=1);

namespace BravoPHP\Database;

final class Pagination
{
    public function __construct(
        public readonly array $items,
        public readonly int $total,
        public readonly int $perPage,
        public readonly int $page,
    ) {
    }

    public function pages(): int
    {
        return (int) ceil($this->total / max(1, $this->perPage));
    }

    public function hasMorePages(): bool
    {
        return $this->page < $this->pages();
    }
}
