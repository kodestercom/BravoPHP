<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use BravoPHP\Http\Request;
use BravoPHP\Http\Response;

final class HealthApiController
{
    public function __invoke(Request $request, array $params = []): Response
    {
        return Response::json(['status' => 'ok', 'framework' => 'BravoPHP', 'version' => '0.2.0']);
    }
}
