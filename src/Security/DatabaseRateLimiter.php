<?php

declare(strict_types=1);

namespace BravoPHP\Security;

use BravoPHP\Contracts\RateLimiterInterface;
use BravoPHP\Database\Connection;
use RuntimeException;
use Throwable;

final class DatabaseRateLimiter implements RateLimiterInterface
{
    public function __construct(private readonly Connection $connection)
    {
    }

    public function allow(string $key, int $limit, int $windowSeconds): bool
    {
        if ($limit < 1 || $windowSeconds < 1) {
            throw new RuntimeException('Rate limit and window must be positive.');
        }

        $pdo = $this->connection->pdo();
        $driver = (string) $pdo->getAttribute(\PDO::ATTR_DRIVER_NAME);
        if (!in_array($driver, ['mysql', 'sqlite'], true)) {
            throw new RuntimeException("Database rate limiting is not supported for driver: {$driver}");
        }

        $pdo->beginTransaction();

        try {
            $insert = $driver === 'sqlite'
                ? 'INSERT OR IGNORE INTO bravo_rate_limits (rate_key, window_started, request_count) '
                    . 'VALUES (:key, :started, 0)'
                : 'INSERT INTO bravo_rate_limits (rate_key, window_started, request_count) '
                    . 'VALUES (:key, :started, 0) ON DUPLICATE KEY UPDATE rate_key = rate_key';
            $this->connection->execute($insert, [
                'key' => hash('sha256', $key),
                'started' => time(),
            ]);

            $select = 'SELECT window_started, request_count FROM bravo_rate_limits WHERE rate_key = :key'
                . ($driver === 'mysql' ? ' FOR UPDATE' : '');
            $record = $this->connection->execute($select, ['key' => hash('sha256', $key)])->fetch();
            if (!is_array($record)) {
                throw new RuntimeException('Unable to load database rate-limit record.');
            }

            $now = time();
            $windowStarted = (int) $record['window_started'];
            $requestCount = (int) $record['request_count'];
            if ($now - $windowStarted >= $windowSeconds) {
                $windowStarted = $now;
                $requestCount = 0;
            }
            $allowed = $requestCount < $limit;
            if ($allowed) {
                ++$requestCount;
            }
            $this->connection->execute(
                'UPDATE bravo_rate_limits SET window_started = :started, request_count = :count WHERE rate_key = :key',
                [
                    'started' => $windowStarted,
                    'count' => $requestCount,
                    'key' => hash('sha256', $key),
                ],
            );
            $pdo->commit();
            return $allowed;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }
}
