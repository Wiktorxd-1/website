<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = ltrim($path, '/');
if ($path === '') {
    readfile(__DIR__ . '/index.html');
    exit;
}
if (file_exists(__DIR__ . '/' . $path . '.html')) {
    header('Content-Type: text/html; charset=UTF-8');
    readfile(__DIR__ . '/' . $path . '.html');
    exit;
}
if (file_exists(__DIR__ . '/' . $path . '.php')) {
    include __DIR__ . '/' . $path . '.php';
    exit;
}
readfile(__DIR__ . '/index.html');
