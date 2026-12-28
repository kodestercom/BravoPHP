<?php

declare(strict_types=1);

namespace App\Bootstrap;

use App\Events\UserRegisteredEvent;
use App\Listeners\SendWelcomeNotificationListener;
use BravoPHP\Events\EventDispatcher;

final class EventRegistry
{
    public static function register(EventDispatcher $events, SendWelcomeNotificationListener $listener): void
    {
        $events->listen(UserRegisteredEvent::class, $listener);
    }
}
