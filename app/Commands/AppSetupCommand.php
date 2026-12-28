<?php

declare(strict_types=1);

namespace App\Commands;

use BravoPHP\Base\BaseTask;
use Closure;
use RuntimeException;

final class AppSetupCommand extends BaseTask
{
    private Closure $write;

    public function __construct(private readonly string $root, ?callable $write = null)
    {
        $this->write = Closure::fromCallable($write ?? static function (string $message): void {
            fwrite(STDOUT, $message . PHP_EOL);
        });
    }

    public function run(array $arguments): int
    {
        $example = $this->root . '/.env.example';
        $target = $this->root . '/.env';
        if (!is_file($target)) {
            $contents = file_get_contents($example);
            if (!is_string($contents)) {
                throw new RuntimeException('Unable to read .env.example.');
            }
            $contents = preg_replace('/^APP_KEY=.*$/m', 'APP_KEY=' . bin2hex(random_bytes(32)), $contents);
            $contents = preg_replace('/^JWT_SECRET=.*$/m', 'JWT_SECRET=' . bin2hex(random_bytes(32)), $contents);
            if (!is_string($contents) || file_put_contents($target, $contents, LOCK_EX) === false) {
                throw new RuntimeException('Unable to create .env with generated application secrets.');
            }
            chmod($target, 0600);
        }
        foreach (['storage/cache/data', 'storage/cache/routes', 'storage/cache/views', 'storage/logs',
            'storage/queue', 'storage/queue/processing', 'storage/sessions', 'storage/uploads',
            'storage/rate-limits'] as $directory) {
            $path = $this->root . '/' . $directory;
            if (!is_dir($path) && !mkdir($path, 0750, true) && !is_dir($path)) {
                throw new RuntimeException("Unable to create {$directory}");
            }
        }
        ($this->write)('BravoPHP application is ready.');
        return 0;
    }
}
