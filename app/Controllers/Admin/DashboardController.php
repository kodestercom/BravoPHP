<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use BravoPHP\Http\Request;
use BravoPHP\Http\Response;

final class DashboardController
{
    public function index(Request $request, array $params = []): Response
    {
        return new Response('<h1>BravoPHP Admin</h1><p>Protected dashboard example.</p>');
    }
}
