<?php

declare(strict_types=1);

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$publicPath = realpath(__DIR__);
$requestedFile = realpath(__DIR__ . DIRECTORY_SEPARATOR . ltrim((string) $requestPath, '/\\'));

if (
    $requestPath !== '/'
    && $publicPath !== false
    && $requestedFile !== false
    && str_starts_with($requestedFile, $publicPath . DIRECTORY_SEPARATOR)
    && is_file($requestedFile)
) {
    return false;
}

require __DIR__ . '/index.php';
