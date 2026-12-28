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

    /**
     * @return array<string, mixed>|null
     */
    protected function hasOne(string $relatedTable, string $foreignKey, mixed $localValue): ?array
    {
        return (new QueryBuilder($this->connection, $relatedTable))
            ->where($foreignKey, '=', $localValue)
            ->first();
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function hasMany(string $relatedTable, string $foreignKey, mixed $localValue): array
    {
        return (new QueryBuilder($this->connection, $relatedTable))
            ->where($foreignKey, '=', $localValue)
            ->get();
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function belongsTo(string $relatedTable, mixed $foreignValue, string $ownerKey = 'id'): ?array
    {
        return (new QueryBuilder($this->connection, $relatedTable))
            ->where($ownerKey, '=', $foreignValue)
            ->first();
    }
}
