<?php

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$file = __DIR__ . $path;

$blockedPath = preg_match('#^/(app|database|docker|storage|tests)(/|$)#i', $path);
$blockedFile = preg_match('#^/(bootstrap|router)\.php$#i', $path);
$hiddenFile = preg_match('#/(\.|%2e)#i', $path);

if ($blockedPath || $blockedFile || $hiddenFile) {
    http_response_code(404);
    echo 'Página não encontrada.';
    return true;
}

if ($path !== '/' && is_file($file)) {
    return false;
}

require __DIR__ . '/index.php';
