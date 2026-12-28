<?php

declare(strict_types=1);

namespace App\Optional\Extensions;

final class CustomTemplateHelpers
{
    public function date(string $format, ?\DateTimeInterface $date = null): string
    {
        return ($date ?? new \DateTimeImmutable())->format($format);
    }
}
