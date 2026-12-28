<?php

declare(strict_types=1);

use BravoPHP\Auth\PasswordHasher;
use BravoPHP\Validation\Validator;
use App\Events\UserRegisteredEvent;
use App\Listeners\SendWelcomeNotificationListener;
use App\Repositories\UserRepository;
use App\Services\UserService;
use BravoPHP\Database\Connection;
use BravoPHP\Database\Migrator;
use BravoPHP\Events\EventDispatcher;
use BravoPHP\Queue\FileQueue;
use BravoPHP\Bootstrap\WebBootstrap;
use BravoPHP\Http\Request;

bravo_test('password hashing verifies passwords without storing plaintext', static function (): void {
    $hash = PasswordHasher::hash('correct-horse-battery');
    bravo_assert($hash !== 'correct-horse-battery');
    bravo_assert(PasswordHasher::verify('correct-horse-battery', $hash));
    bravo_assert(!PasswordHasher::verify('incorrect', $hash));
});

bravo_test('registration rules require confirmed strong passwords', static function (): void {
    $validator = new Validator([
        'name' => 'Developer',
        'email' => 'developer@example.test',
        'password' => 'short',
        'password_confirmation' => 'different',
    ], [
        'name' => 'required|string|min:2',
        'email' => 'required|email',
        'password' => 'required|string|min:10|confirmed',
    ]);
    bravo_assert(!$validator->passes());
    bravo_assert(isset($validator->errors()['password']));
});

bravo_test('registration persists a hashed account and queues a welcome email', static function (): void {
    if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
        return;
    }
    $connection = new Connection('sqlite::memory:');
    (new Migrator($connection, dirname(__DIR__, 2) . '/database/migrations'))->migrate();
    $directory = sys_get_temp_dir() . '/bravo-auth-queue-' . bin2hex(random_bytes(5));
    $queue = new FileQueue($directory);
    $events = new EventDispatcher();
    $events->listen(UserRegisteredEvent::class, new SendWelcomeNotificationListener($queue));
    try {
        $service = new UserService(new UserRepository($connection), $events);
        $result = $service->register([
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.test',
            'password' => 'a-unique-long-password',
            'password_confirmation' => 'a-unique-long-password',
        ]);
        bravo_assert(isset($result['user']));
        $stored = (new UserRepository($connection))->findByEmail('ada@example.test');
        bravo_assert($stored !== null && PasswordHasher::verify('a-unique-long-password', $stored['password_hash']));
        $job = $queue->pop();
        bravo_assert($job !== null && $job['type'] === 'welcome-email');
        $queue->delete($job['id']);
        $duplicate = $service->register([
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.test',
            'password' => 'a-unique-long-password',
            'password_confirmation' => 'a-unique-long-password',
        ]);
        bravo_assert(isset($duplicate['errors']['email']));
    } finally {
        foreach (glob($directory . '/*.json') ?: [] as $file) {
            unlink($file);
        }
        foreach (glob($directory . '/processing/*.json') ?: [] as $file) {
            unlink($file);
        }
        @rmdir($directory . '/processing');
        @rmdir($directory);
    }
});

bravo_test('web login endpoint rate limits repeated requests from the same client', static function (): void {
    $sessionDirectory = sys_get_temp_dir() . '/bravo-auth-session-' . bin2hex(random_bytes(5));
    mkdir($sessionDirectory);
    $rateLimitDirectory = dirname(__DIR__, 2) . '/storage/rate-limits';
    $client = 'test-client-' . bin2hex(random_bytes(5));
    $rateLimitFile = $rateLimitDirectory . '/' . hash('sha256', $client) . '.json';
    $previousPath = session_save_path();
    $previousName = session_name();
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }
    session_save_path($sessionDirectory);
    session_id(bin2hex(random_bytes(16)));

    try {
        $app = WebBootstrap::create(dirname(__DIR__, 2));
        for ($attempt = 0; $attempt < 10; ++$attempt) {
            $response = $app->handle(new Request(
                'POST',
                '/login',
                body: [],
                server: ['REMOTE_ADDR' => $client],
            ));
            bravo_assert($response->status() === 419);
        }
        $limited = $app->handle(new Request(
            'POST',
            '/login',
            body: [],
            server: ['REMOTE_ADDR' => $client],
        ));
        bravo_assert($limited->status() === 429);
    } finally {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        session_save_path($previousPath);
        session_name($previousName);
        foreach (glob($sessionDirectory . '/*') ?: [] as $file) {
            unlink($file);
        }
        rmdir($sessionDirectory);
        if (is_file($rateLimitFile)) {
            unlink($rateLimitFile);
        }
    }
});
