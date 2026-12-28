<?php

declare(strict_types=1);

namespace BravoPHP\Debug;

use BravoPHP\Contracts\LoggerInterface;
use Throwable;

final class ErrorHandler
{
    public function __construct(private readonly LoggerInterface $logger, private readonly bool $debug = false)
    {
    }

    public function register(): void
    {
        set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
            if (!(error_reporting() & $severity)) {
                return false;
            }
            $this->logger->log('error', $message, ['file' => $file, 'line' => $line, 'severity' => $severity]);
            return true;
        });
        set_exception_handler(function (Throwable $exception): void {
            $this->logger->log('critical', $exception->getMessage(), [
                'exception' => $exception::class,
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ]);
            http_response_code(500);
            echo $this->debug
                ? htmlspecialchars((string) $exception, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
                : 'Internal Server Error';
        });
    }
}
