<?php

declare(strict_types=1);

namespace BravoPHP\Database;

use InvalidArgumentException;

final class QueryBuilder
{
    /** @var list<string> */
    private array $conditions = [];
    /** @var array<string, mixed> */
    private array $parameters = [];
    /** @var list<string> */
    private array $orders = [];
    private int $limit = 0;
    private int $offset = 0;

    public function __construct(private readonly Connection $connection, private readonly string $table)
    {
        self::identifier($table);
    }

    /** @param list<string> $columns */
    public function select(array $columns = ['*']): self
    {
        foreach ($columns as $column) {
            if ($column !== '*') {
                self::identifier($column);
            }
        }
        $this->select = implode(', ', $columns);
        return $this;
    }

    public function where(string $column, string $operator, mixed $value): self
    {
        self::identifier($column);
        if (!in_array($operator, ['=', '!=', '<>', '<', '<=', '>', '>=', 'LIKE'], true)) {
            throw new InvalidArgumentException('Unsupported query operator.');
        }
        $key = 'p' . count($this->parameters);
        $this->conditions[] = "{$column} {$operator} :{$key}";
        $this->parameters[$key] = $value;
        return $this;
    }

    public function orderBy(string $column, string $direction = 'ASC'): self
    {
        self::identifier($column);
        $direction = strtoupper($direction);
        if (!in_array($direction, ['ASC', 'DESC'], true)) {
            throw new InvalidArgumentException('Sort direction must be ASC or DESC.');
        }
        $this->orders[] = "{$column} {$direction}";
        return $this;
    }

    public function limit(int $limit, int $offset = 0): self
    {
        if ($limit < 1 || $offset < 0) {
            throw new InvalidArgumentException('Limit must be positive and offset cannot be negative.');
        }
        $this->limit = $limit;
        $this->offset = $offset;
        return $this;
    }

    /** @return list<array<string, mixed>> */
    public function get(): array
    {
        $sql = 'SELECT ' . ($this->select ?? '*') . ' FROM ' . $this->table;
        if ($this->conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $this->conditions);
        }
        if ($this->orders !== []) {
            $sql .= ' ORDER BY ' . implode(', ', $this->orders);
        }
        if ($this->limit > 0) {
            $sql .= ' LIMIT ' . $this->limit . ' OFFSET ' . $this->offset;
        }
        return $this->connection->execute($sql, $this->parameters)->fetchAll();
    }

    public function first(): ?array
    {
        $rows = $this->limit(1)->get();
        return $rows[0] ?? null;
    }

    private ?string $select = null;

    private static function identifier(string $value): void
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $value)) {
            throw new InvalidArgumentException("Invalid SQL identifier: {$value}");
        }
    }
}
