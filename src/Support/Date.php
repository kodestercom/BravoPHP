<?php

declare(strict_types=1);

namespace BravoPHP\Support;

use DateTimeImmutable;
use DateTimeInterface;

final class Date
{
    public static function now(?\DateTimeZone $timezone = null): DateTimeImmutable
    {
        return new DateTimeImmutable('now', $timezone);
    }

    public static function iso(DateTimeInterface $date): string
    {
        return $date->format(DATE_ATOM);
    }
}
