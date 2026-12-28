<?php

declare(strict_types=1);

namespace App\Jobs;

use BravoPHP\Mail\Mailer;
use BravoPHP\Queue\JobInterface;

final class SendWelcomeEmailJob implements JobInterface
{
    public function __construct(private readonly Mailer $mailer, private readonly string $fromAddress)
    {
    }

    public function handle(array $payload): void
    {
        $email = (string) ($payload['email'] ?? '');
        $name = htmlspecialchars((string) ($payload['name'] ?? 'there'), ENT_QUOTES, 'UTF-8');
        $this->mailer->send($email, 'Welcome to BravoPHP', "<p>Welcome, {$name}!</p>", $this->fromAddress);
    }
}
