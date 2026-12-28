<?php

declare(strict_types=1);

namespace BravoPHP\Contracts;

interface AsyncResetInterface
{
    public function reset(): void;
}
