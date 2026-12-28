<?php

declare(strict_types=1);

namespace App\Middlewares;

use BravoPHP\Base\BaseMiddleware;
use BravoPHP\Http\Request;
use BravoPHP\Http\Response;

final class LocaleMiddleware extends BaseMiddleware
{
    /** @param list<string> $supported */
    public function __construct(private readonly array $supported, private readonly string $default = 'en')
    {
    }

    public function process(Request $request, callable $next): Response
    {
        $language = substr((string) $request->header('Accept-Language', $this->default), 0, 2);
        $locale = in_array($language, $this->supported, true) ? $language : $this->default;
        $_SERVER['BRAVOPHP_LOCALE'] = $locale;
        return $next($request);
    }
}
