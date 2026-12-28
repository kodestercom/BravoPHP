<?php

declare(strict_types=1);

use App\Commands\AppSetupCommand;

bravo_test('application setup creates private env with unique cryptographic secrets', static function (): void {
    $root = sys_get_temp_dir() . '/bravo-setup-' . bin2hex(random_bytes(5));
    mkdir($root);
    file_put_contents($root . '/.env.example', "APP_KEY=\nJWT_SECRET=\n");
    try {
        ob_start();
        try {
            (new AppSetupCommand($root, static fn (): null => null))->run([]);
        } finally {
            ob_end_clean();
        }
        $env = file_get_contents($root . '/.env');
        preg_match('/^APP_KEY=(.+)$/m', (string) $env, $appKey);
        preg_match('/^JWT_SECRET=(.+)$/m', (string) $env, $jwtSecret);
        bravo_assert(isset($appKey[1], $jwtSecret[1]));
        bravo_assert(strlen($appKey[1]) === 64 && strlen($jwtSecret[1]) === 64);
        bravo_assert($appKey[1] !== $jwtSecret[1]);
        bravo_assert((fileperms($root . '/.env') & 0077) === 0);
    } finally {
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST,
        );
        foreach ($files as $file) {
            $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }
        rmdir($root);
    }
});
