<?php

declare(strict_types=1);

namespace BravoPHP\Contracts;

interface QueueDriverInterface
{
    /** @param array<string, mixed> $payload */
    public function push(string $type, array $payload): string;

    /** @return array{id: string, type: string, payload: array<string, mixed>}|null */
    public function pop(): ?array;

    public function delete(string $id): void;

    public function release(string $id): void;
}
