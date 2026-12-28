<?php

declare(strict_types=1);

if (!function_exists('bravo_escape')) {
    function bravo_escape(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
