<?php

declare(strict_types=1);

namespace App\Controllers;

use BravoPHP\Http\Response;

final class DefaultController
{
    public function notFound(): Response
    {
        return Response::text('Page not found', 404);
    }
}
