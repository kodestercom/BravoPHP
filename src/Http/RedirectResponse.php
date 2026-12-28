<?php

declare(strict_types=1);

namespace BravoPHP\Http;

final class RedirectResponse
{
    public static function to(string $url, int $status = 302): Response
    {
        return Response::redirect($url, $status);
    }
}
