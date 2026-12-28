<?php

declare(strict_types=1);

namespace BravoPHP\Bootstrap;

use BravoPHP\Queue\FileQueue;

final class QueueBootstrap
{
    public static function create(string $root): FileQueue
    {
        return new FileQueue($root . '/storage/queue');
    }
}
