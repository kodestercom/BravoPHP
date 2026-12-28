<?php

declare(strict_types=1);

namespace BravoPHP\Database;

use PDO;
use RuntimeException;

final class Migrator
{
    public function __construct(private readonly Connection $connection, private readonly string $directory)
    {
        $this->connection->pdo()->exec(
            'CREATE TABLE IF NOT EXISTS bravo_migrations (migration VARCHAR(255) PRIMARY KEY, applied_at VARCHAR(40) NOT NULL)'
        );
    }

    /** @return list<string> */
    public function migrate(): array
    {
        $applied = $this->connection->execute('SELECT migration FROM bravo_migrations')->fetchAll(PDO::FETCH_COLUMN);
        $done = [];
        foreach (glob(rtrim($this->directory, DIRECTORY_SEPARATOR) . '/*.php') ?: [] as $file) {
            $name = basename($file);
            if (in_array($name, $applied, true)) {
                continue;
            }
            $migration = require $file;
            if (!is_callable($migration)) {
                throw new RuntimeException("Migration must return a callable: {$name}");
            }
            $apply = static function (Connection $connection) use ($migration, $name): void {
                $migration($connection->pdo());
                $connection->execute(
                    'INSERT INTO bravo_migrations (migration, applied_at) VALUES (:name, :applied)',
                    ['name' => $name, 'applied' => date(DATE_ATOM)],
                );
            };
            if ($this->connection->pdo()->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
                $apply($this->connection);
            } else {
                $this->connection->transaction($apply);
            }
            $done[] = $name;
        }
        return $done;
    }
}
