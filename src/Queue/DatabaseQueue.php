<?php

declare(strict_types=1);

namespace BravoPHP\Queue;

use BravoPHP\Contracts\QueueDriverInterface;
use BravoPHP\Database\Connection;
use RuntimeException;

final class DatabaseQueue implements QueueDriverInterface
{
    public function __construct(private readonly Connection $connection)
    {
    }

    public function push(string $type, array $payload): string
    {
        $id = bin2hex(random_bytes(16));
        $this->connection->execute(
            'INSERT INTO jobs (id, type, payload, reserved, created_at) VALUES (:id, :type, :payload, 0, :created)',
            [
                'id' => $id,
                'type' => $type,
                'payload' => json_encode($payload, JSON_THROW_ON_ERROR),
                'created' => sprintf('%020d', (int) (microtime(true) * 1_000_000)),
            ],
        );
        return $id;
    }

    public function pop(): ?array
    {
        return $this->connection->transaction(function (Connection $connection): ?array {
            $job = $connection->execute(
                'SELECT id, type, payload FROM jobs WHERE reserved = 0 ORDER BY created_at ASC LIMIT 1'
            )->fetch();
            if (!is_array($job)) {
                return null;
            }
            $changed = $connection->execute(
                'UPDATE jobs SET reserved = 1 WHERE id = :id AND reserved = 0',
                ['id' => $job['id']],
            )->rowCount();
            if ($changed !== 1) {
                return null;
            }
            $payload = json_decode((string) $job['payload'], true);
            if (!is_array($payload)) {
                throw new RuntimeException('Queued job payload is invalid.');
            }
            return ['id' => (string) $job['id'], 'type' => (string) $job['type'], 'payload' => $payload];
        });
    }

    public function delete(string $id): void
    {
        $this->connection->execute('DELETE FROM jobs WHERE id = :id', ['id' => $id]);
    }

    public function release(string $id): void
    {
        $this->connection->execute('UPDATE jobs SET reserved = 0 WHERE id = :id', ['id' => $id]);
    }
}
