<?php

declare(strict_types=1);

if (!class_exists(\Workerman\Worker::class)) {
    fwrite(STDERR, "Workerman is optional. Install Workerman in your application to use this adapter.\n");
    exit(1);
}

$worker = new \Workerman\Worker('http://0.0.0.0:8081');
$worker->count = 2;
$worker->onMessage = static function ($connection, $request): void {
    $root = __DIR__;
    $application = \BravoPHP\Bootstrap\WebBootstrap::create($root);
    $serverContext = [
        'REMOTE_ADDR' => method_exists($connection, 'getRemoteIp') ? (string) $connection->getRemoteIp() : '',
        'HTTP_X_FORWARDED_PROTO' => (string) ($request->header('x-forwarded-proto') ?? ''),
    ];
    $appRequest = new \BravoPHP\Http\Request(
        strtoupper($request->method()),
        $request->uri(),
        $request->get() ?? [],
        $request->post() ?? [],
        $request->header() ?? [],
        $serverContext,
    );
    $result = $application->handle($appRequest);
    $connection->send(new \Workerman\Protocols\Http\Response(
        $result->status(),
        $result->headers(),
        $result->body(),
    ));
};
\Workerman\Worker::runAll();
