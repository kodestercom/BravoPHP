<?php

declare(strict_types=1);

namespace BravoPHP\Mail;

use RuntimeException;

final class Mailer
{
    public function send(string $to, string $subject, string $html, string $from): void
    {
        foreach ([$to, $from] as $address) {
            if (filter_var($address, FILTER_VALIDATE_EMAIL) === false) {
                throw new RuntimeException('Mail address is invalid.');
            }
        }
        if (preg_match('/[\r\n]/', $subject . $from)) {
            throw new RuntimeException('Mail headers cannot contain newlines.');
        }
        $headers = [
            'From: ' . $from,
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
        ];
        if (!mail($to, $subject, $html, implode("\r\n", $headers))) {
            throw new RuntimeException('The configured PHP mail transport rejected the message.');
        }
    }
}
