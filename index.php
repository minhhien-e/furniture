<?php

if (PHP_SAPI === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($path !== '/' && $path !== '/index.php' && is_file(__DIR__ . $path)) {
        return false;
    }
}

require_once __DIR__ . '/routes/web.php';
