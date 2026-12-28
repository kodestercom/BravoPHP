<?php

declare(strict_types=1);

namespace BravoPHP\Testing;

use BravoPHP\Application;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;

final class HttpTestClient
{
    public function __construct(private readonly Application $application)
    {
    }

    /** @param array<string, mixed> $query */
    public function get(string $path, array $query = [], array $headers = []): Response
    {
        return $this->application->handle(new Request('GET', $path, $query, [], $headers));
    }

    /** @param array<string, mixed> $body */
    public function post(string $path, array $body = [], array $headers = []): Response
    {
        return $this->application->handle(new Request('POST', $path, [], $body, $headers));
    }
}
