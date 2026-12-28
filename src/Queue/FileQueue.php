<?php

declare(strict_types=1);

namespace BravoPHP\Queue;

use BravoPHP\Contracts\QueueDriverInterface;
use RuntimeException;

final class FileQueue implements QueueDriverInterface
{
    private string $processing;

    public function __construct(private readonly string $directory)
    {
        $this->processing = rtrim($directory, DIRECTORY_SEPARATOR) . '/processing';
        foreach ([$directory, $this->processing] as $path) {
            if (!is_dir($path) && !mkdir($path, 0750, true) && !is_dir($path)) {
                throw new RuntimeException("Unable to create queue directory: {$path}");
            }
        }
    }

    public function push(string $type, array $payload): string
    {
        $id = bin2hex(random_bytes(16));
        $createdAt = (int) (microtime(true) * 1_000_000);
        $json = json_encode([
            'id' => $id,
            'type' => $type,
            'payload' => $payload,
            'created_at' => $createdAt,
        ], JSON_THROW_ON_ERROR);
        $path = rtrim($this->directory, DIRECTORY_SEPARATOR) . '/'
            . sprintf('%020d-%s.json', $createdAt, $id);
        if (file_put_contents($path, $json, LOCK_EX) === false) {
            throw new RuntimeException('Unable to enqueue job.');
        }
        return $id;
    }

    public function pop(): ?array
    {
        $files = glob(rtrim($this->directory, DIRECTORY_SEPARATOR) . '/*.json') ?: [];
        sort($files, SORT_STRING);
        foreach ($files as $file) {
            $record = json_decode((string) file_get_contents($file), true);
            if (!is_array($record) || !isset($record['id'], $record['type'])
                || !is_array($record['payload'] ?? null)) {
                throw new RuntimeException("Queue record is corrupt: {$file}");
            }
            $id = basename((string) $record['id']);
            $claimed = $this->processing . "/{$id}.json";
            if (rename($file, $claimed)) {
                return $record;
            }
            if (is_file($file)) {
                throw new RuntimeException("Unable to claim queue record: {$file}");
            }
        }
        return null;
    }

    public function delete(string $id): void
    {
        $path = $this->processing . '/' . basename($id) . '.json';
        if (is_file($path) && !unlink($path)) {
            throw new RuntimeException('Unable to remove completed job.');
        }
    }

    public function release(string $id): void
    {
        $id = basename($id);
        $processing = $this->processing . "/{$id}.json";
        $record = is_file($processing) ? json_decode((string) file_get_contents($processing), true) : null;
        if (!is_array($record) || !isset($record['created_at'])) {
            throw new RuntimeException('Cannot release a missing or invalid queue record.');
        }
        $queued = rtrim($this->directory, DIRECTORY_SEPARATOR) . '/'
            . sprintf('%020d-%s.json', (int) $record['created_at'], $id);
        if (is_file($processing) && !rename($processing, $queued)) {
            throw new RuntimeException('Unable to release job back to the queue.');
        }
    }
}
