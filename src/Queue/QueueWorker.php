<?php

declare(strict_types=1);

namespace BravoPHP\Queue;

use BravoPHP\Contracts\LoggerInterface;
use BravoPHP\Contracts\QueueDriverInterface;
use RuntimeException;
use Throwable;

final class QueueWorker
{
    /** @param array<string, callable(array<string, mixed>): void> $handlers */
    public function __construct(
        private readonly QueueDriverInterface $queue,
        private readonly array $handlers,
        private readonly ?LoggerInterface $logger = null,
    ) {
    }

    public function runOnce(): bool
    {
        $job = $this->queue->pop();
        if ($job === null) {
            return false;
        }
        try {
            $handler = $this->handlers[$job['type']] ?? null;
            if ($handler === null) {
                throw new RuntimeException("No queue handler registered for {$job['type']}.");
            }
            $handler($job['payload']);
            $this->queue->delete($job['id']);
        } catch (Throwable $exception) {
            $this->logger?->log('error', 'Queue job failed.', [
                'job' => $job['id'],
                'type' => $job['type'],
                'error' => $exception->getMessage(),
            ]);
            $this->queue->release($job['id']);
            throw $exception;
        }
        return true;
    }
}
