<?php

declare(strict_types=1);

use App\Commands\AppSetupCommand;
use App\Commands\Demo\HelloCommand;
use App\Commands\RotateLogsCommand;

return static function (string $command, array $arguments, string $root): int {
    return match ($command) {
        'app:setup' => (new AppSetupCommand($root))->run($arguments),
        'demo:hello' => (new HelloCommand())->run($arguments),
        'log:rotate' => (new RotateLogsCommand($root . '/storage/logs/bravophp.log'))->run($arguments),
        default => 1,
    };
};
