<?php

declare(strict_types=1);

namespace BravoPHP\Base;

use BravoPHP\Database\Connection;
use BravoPHP\Database\QueryBuilder;

abstract class BaseModel
{
    public function __construct(protected readonly Connection $connection)
    {
    }

    abstract protected function table(): string;

    protected function query(): QueryBuilder
    {
        return new QueryBuilder($this->connection, $this->table());
    }
}
