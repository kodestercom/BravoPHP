<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

$basePath = dirname(__DIR__);
if (PHP_SAPI === 'cli-server') {
    $requestPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    $assetPath = is_string($requestPath) ? realpath(__DIR__ . $requestPath) : false;
    $publicPath = realpath(__DIR__);
    if ($assetPath !== false && $publicPath !== false
        && str_starts_with($assetPath, $publicPath . DIRECTORY_SEPARATOR)
        && is_file($assetPath)) {
        return false;
    }
}

$app = \BravoPHP\Bootstrap\WebBootstrap::create($basePath);
$app->handle()->send();
