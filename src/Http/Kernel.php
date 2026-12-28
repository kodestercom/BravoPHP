<?php

declare(strict_types=1);

namespace BravoPHP\Http;

use BravoPHP\Application;

final class Kernel
{
    public function __construct(private readonly Application $application)
    {
    }

    public function handle(?Request $request = null): Response
    {
        return $this->application->handle($request);
    }
}
