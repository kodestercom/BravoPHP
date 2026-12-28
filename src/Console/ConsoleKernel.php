<?php

declare(strict_types=1);

namespace BravoPHP\Console;

use BravoPHP\Database\ConnectionManager;
use BravoPHP\Database\Migrator;
use BravoPHP\Queue\FileQueue;
use BravoPHP\Queue\QueueWorker;
use RuntimeException;

final class ConsoleKernel
{
    public function __construct(private readonly string $root)
    {
    }

    public function run(array $arguments): int
    {
        $input = new Input($arguments);
        $output = new Output();
        $command = $input->command();
        $positionals = $input->positional();
        try {
            return match ($command) {
                'help', '--help', '-h' => $this->help($output),
                'route:list' => $this->routes($output),
                'serve' => $this->serve(),
                'app:setup' => $this->appSetup($output),
                'make:controller', 'make:middleware', 'make:model', 'make:service',
                'make:validator', 'make:command', 'make:module', 'make:migration'
                    => $this->generate($command, $positionals, $output),
                'db:migrate' => $this->migrate($output),
                'db:seed' => $this->seed($output),
                'cache:clear' => $this->clearCache($output),
                'queue:work' => $this->queueWork($output),
                default => $this->unknown($command, $output),
            };
        } catch (\Throwable $exception) {
            $output->error(Color::red($exception->getMessage()));
            return 1;
        }
    }

    private function help(Output $output): int
    {
        $output->line('BravoPHP — Bravo Framework PHP');
        $output->line('Commands: serve, route:list, app:setup, db:migrate, db:seed, cache:clear, queue:work');
        $output->line('Generators: make:controller, make:middleware, make:model, make:service, make:validator, make:command, make:module, make:migration');
        return 0;
    }

    private function routes(Output $output): int
    {
        $app = new \BravoPHP\Application($this->root);
        $routes = require $this->root . '/routes/web.php';
        $routes($app);
        foreach ($app->router()->routes() as $route) {
            $output->line(str_pad($route['method'], 8) . $route['path']);
        }
        return 0;
    }

    private function serve(): int
    {
        $public = escapeshellarg($this->root . '/public');
        $router = escapeshellarg($this->root . '/public/index.php');
        passthru(escapeshellarg(PHP_BINARY) . " -S 127.0.0.1:8000 -t {$public} {$router}", $status);
        return $status;
    }

    private function appSetup(Output $output): int
    {
        $task = new \App\Commands\AppSetupCommand($this->root);
        $status = $task->run([]);
        $output->success('Application setup complete.');
        return $status;
    }

    private function generate(string $command, array $arguments, Output $output): int
    {
        $kind = substr($command, strlen('make:'));
        $name = $arguments[0] ?? '';
        $path = (new Generator($this->root))->make($kind, $name);
        $output->success("Created {$path}");
        return 0;
    }

    private function migrate(Output $output): int
    {
        $config = \BravoPHP\Config\Config::fromDirectory($this->root . '/config');
        $connections = new ConnectionManager($config->get('database.connections'));
        $migrations = new Migrator($connections->connection(), $this->root . '/database/migrations');
        $done = $migrations->migrate();
        foreach ($done as $name) {
            $output->line("Migrated {$name}");
        }
        $output->success(count($done) . ' migration(s) applied.');
        return 0;
    }

    private function seed(Output $output): int
    {
        $config = \BravoPHP\Config\Config::fromDirectory($this->root . '/config');
        $pdo = (new ConnectionManager($config->get('database.connections')))->connection()->pdo();
        (new \Database\Seeders\RoleSeeder())->run($pdo);
        (new \Database\Seeders\AdminUserSeeder())->run($pdo);
        $output->success('Database seeded.');
        return 0;
    }

    private function clearCache(Output $output): int
    {
        $cache = new \BravoPHP\Cache\FileCache($this->root . '/storage/cache/data');
        $cache->clear();
        $output->success('Cache cleared.');
        return 0;
    }

    private function queueWork(Output $output): int
    {
        $queue = new FileQueue($this->root . '/storage/queue');
        $config = \BravoPHP\Config\Config::fromDirectory($this->root . '/config');
        $from = (string) $config->get('mail.from_address', 'noreply@example.test');
        $worker = new QueueWorker($queue, [
            'welcome-email' => static function (array $payload) use ($from): void {
                (new \App\Jobs\SendWelcomeEmailJob(new \BravoPHP\Mail\Mailer(), $from))->handle($payload);
            },
        ], new \BravoPHP\Log\FileLogger($this->root . '/storage/logs/bravophp.log'));
        $handled = 0;
        while (true) {
            if ($worker->runOnce()) {
                ++$handled;
                continue;
            }
            if ($handled > 0) {
                $output->line("Processed {$handled} job(s).");
            }
            usleep(500_000);
        }
    }

    private function unknown(string $command, Output $output): int
    {
        $output->error("Unknown command: {$command}");
        return 2;
    }
}
