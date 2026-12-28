<?php

declare(strict_types=1);

namespace App\Controllers;

use BravoPHP\Http\Request;
use BravoPHP\Http\Response;
use BravoPHP\View\View;

final class HomeController
{
    public function __construct(private readonly View $view)
    {
    }

    public function index(Request $request, array $params = []): Response
    {
        return new Response($this->view->render('home'));
    }

    public function hello(Request $request, array $params): Response
    {
        return Response::json(['message' => 'Hello, ' . ($params['name'] ?? 'developer') . '!']);
    }

    public function health(Request $request, array $params = []): Response
    {
        return Response::json(['status' => 'ok', 'framework' => 'BravoPHP', 'version' => '0.2.0']);
    }
}
