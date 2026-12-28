<?php

declare(strict_types=1);

if (!class_exists(\Swoole\Http\Server::class)) {
    fwrite(STDERR, "Swoole is optional. Install the Swoole extension to use this adapter.\n");
    exit(1);
}

$root = __DIR__;
$server = new \Swoole\Http\Server('0.0.0.0', 9501);
$server->on('request', static function ($request, $response) use ($root): void {
    $application = \BravoPHP\Bootstrap\WebBootstrap::create($root);
    $serverContext = $request->server ?? [];
    $serverContext['REMOTE_ADDR'] = (string) ($serverContext['remote_addr'] ?? '');
    $serverContext['HTTP_X_FORWARDED_PROTO'] = (string) ($request->header['x-forwarded-proto'] ?? '');
    $serverContext['REQUEST_SCHEME'] = (string) ($serverContext['request_scheme'] ?? '');
    $appRequest = new \BravoPHP\Http\Request(
        strtoupper($request->server['request_method'] ?? 'GET'),
        $request->server['request_uri'] ?? '/',
        $request->get ?? [],
        $request->post ?? [],
        $request->header ?? [],
        $serverContext,
    );
    $result = $application->handle($appRequest);
    $response->status($result->status());
    foreach ($result->headers() as $name => $value) {
        $response->header($name, $value);
    }
    $response->end($result->body());
});
$server->start();
