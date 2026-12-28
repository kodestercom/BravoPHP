<?php

declare(strict_types=1);

namespace BravoPHP\Base;

use BravoPHP\Http\Response;

abstract class BaseController
{
    protected function json(array $data, int $status = 200): Response
    {
        return Response::json($data, $status);
    }

    protected function redirect(string $location, int $status = 302): Response
    {
        return Response::redirect($location, $status);
    }
}
