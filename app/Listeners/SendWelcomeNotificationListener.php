<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\UserRegisteredEvent;
use BravoPHP\Contracts\QueueDriverInterface;

final class SendWelcomeNotificationListener
{
    public function __construct(private readonly QueueDriverInterface $queue)
    {
    }

    public function __invoke(UserRegisteredEvent $event): void
    {
        $this->queue->push('welcome-email', [
            'name' => $event->user->name,
            'email' => $event->user->email,
        ]);
    }
}
