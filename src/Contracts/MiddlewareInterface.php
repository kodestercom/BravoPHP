<?php

declare(strict_types=1);

namespace BravoPHP\Contracts;

use BravoPHP\Http\Request;
use BravoPHP\Http\Response;

interface MiddlewareInterface
{
    /** @param callable(Request): Response $next */
    public function process(Request $request, callable $next): Response;
}
