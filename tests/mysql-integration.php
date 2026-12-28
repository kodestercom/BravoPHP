<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use BravoPHP\Database\Connection;
use BravoPHP\Database\ConnectionManager;
use BravoPHP\Database\Migrator;
use BravoPHP\Database\QueryBuilder;
use BravoPHP\Queue\DatabaseQueue;
use BravoPHP\Security\DatabaseRateLimiter;
use App\Bootstrap\RateLimiterFactory;

$dsn = getenv('BRAVO_MYSQL_DSN');
$username = getenv('BRAVO_MYSQL_USER');
$password = getenv('BRAVO_MYSQL_PASSWORD');
if (!is_string($dsn) || !str_starts_with($dsn, 'mysql:')
    || !is_string($username) || $username === ''
    || !is_string($password)) {
    fwrite(STDERR, "Set BRAVO_MYSQL_DSN, BRAVO_MYSQL_USER, and BRAVO_MYSQL_PASSWORD for a disposable MySQL database.\n");
    exit(2);
}

$assert = static function (bool $condition, string $message): void {
    if (!$condition) {
        throw new RuntimeException($message);
    }
};

$connection = new Connection($dsn, $username, $password);
$previousAppEnv = $_ENV['APP_ENV'] ?? null;
$previousRateLimitDriver = $_ENV['RATE_LIMIT_DRIVER'] ?? null;
try {
    $_ENV['APP_ENV'] = 'production';
    unset($_ENV['RATE_LIMIT_DRIVER']);
    $authConfig = require __DIR__ . '/../config/auth.php';
    $assert($authConfig['rate_limit']['driver'] === 'database', 'Production should default to the database rate limiter.');
    $productionLimiter = RateLimiterFactory::create(
        $authConfig['rate_limit'],
        sys_get_temp_dir() . '/bravo-unused-rate-limits',
        new ConnectionManager(['default' => ['dsn' => $dsn, 'username' => $username, 'password' => $password]]),
    );
    $assert($productionLimiter instanceof DatabaseRateLimiter, 'Production limiter factory should select the SQL backend.');
} finally {
    if ($previousAppEnv === null) {
        unset($_ENV['APP_ENV']);
    } else {
        $_ENV['APP_ENV'] = $previousAppEnv;
    }
    if ($previousRateLimitDriver === null) {
        unset($_ENV['RATE_LIMIT_DRIVER']);
    } else {
        $_ENV['RATE_LIMIT_DRIVER'] = $previousRateLimitDriver;
    }
}

$migrationDirectory = __DIR__ . '/../database/migrations';
$migrator = new Migrator($connection, $migrationDirectory);
$applied = $migrator->migrate();
$migrationFiles = glob($migrationDirectory . '/*.php') ?: [];
$assert(count($applied) === count($migrationFiles), 'Expected every migration to apply to the empty MySQL database.');
$assert($migrator->migrate() === [], 'Migrations should be idempotently skipped after applying.');

$role = $connection->execute('SELECT id FROM roles WHERE name = :name', ['name' => 'user'])->fetch();
$assert(is_array($role), 'The role migration should seed the user role.');
$foreignKeyRejected = false;
try {
    $connection->execute(
        'INSERT INTO users (name, email, password_hash, role_id, created_at) '
            . 'VALUES (:name, :email, :password, :role, :created)',
        [
            'name' => 'Invalid Role',
            'email' => 'invalid-role@example.test',
            'password' => password_hash('integration-test-password', PASSWORD_DEFAULT),
            'role' => 999999999,
            'created' => date(DATE_ATOM),
        ],
    );
} catch (PDOException) {
    $foreignKeyRejected = true;
}
$assert($foreignKeyRejected, 'MySQL should enforce the users-to-roles foreign key.');

$connection->execute(
    'INSERT INTO users (name, email, password_hash, role_id, created_at) '
        . 'VALUES (:name, :email, :password, :role, :created)',
    [
        'name' => 'Bravo Test',
        'email' => 'mysql-integration@example.test',
        'password' => password_hash('integration-test-password', PASSWORD_DEFAULT),
        'role' => $role['id'],
        'created' => date(DATE_ATOM),
    ],
);
$user = (new QueryBuilder($connection, 'users'))
    ->select(['id', 'email'])
    ->where('email', '=', 'mysql-integration@example.test')
    ->first();
$assert(is_array($user) && $user['email'] === 'mysql-integration@example.test', 'MySQL query builder should read inserted user.');

$queue = new DatabaseQueue($connection);
$jobId = $queue->push('mysql-integration', ['message' => 'hello']);
$job = $queue->pop();
$assert($job !== null && $job['id'] === $jobId && $job['payload']['message'] === 'hello', 'MySQL queue should reserve and return a job.');
$queue->delete($jobId);
$assert($queue->pop() === null, 'MySQL queue should return no job after deletion.');

$limiterA = new DatabaseRateLimiter($connection);
$limiterB = new DatabaseRateLimiter(new Connection($dsn, $username, $password));
$key = 'mysql-integration-' . bin2hex(random_bytes(8));
$assert($limiterA->allow($key, 2, 60), 'First shared rate-limit request should be allowed.');
$assert($limiterB->allow($key, 2, 60), 'Second database connection should share the rate-limit counter.');
$assert(!$limiterA->allow($key, 2, 60), 'Request above the shared rate limit should be denied.');

$version = $connection->execute('SELECT VERSION()')->fetchColumn();
printf("MySQL integration passed on %s: migrations, query builder/FK, database queue, shared rate limiter.\n", $version);
