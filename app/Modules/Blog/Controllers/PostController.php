<?php

declare(strict_types=1);

namespace App\Modules\Blog\Controllers;

use App\Modules\Blog\Models\PostModel;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;

final class PostController
{
    public function __construct(private readonly PostModel $posts)
    {
    }

    public function index(Request $request, array $params = []): Response
    {
        return Response::json(['data' => $this->posts->published()]);
    }
}
