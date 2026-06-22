<?php
$envFile = dirname(__DIR__) . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if (empty($trimmed) || strpos($trimmed, '#') === 0) {
            continue;
        }
        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            $name = trim($parts[0]);
            $value = trim($parts[1]);
            if (preg_match('/^([\'"])(.*)\1$/', $value, $matches)) {
                $value = $matches[2];
            }
            $value = trim($value);
            putenv("{$name}={$value}");
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

define('SPOTIFY_CLIENT_ID', getenv('SPOTIFY_CLIENT_ID') ?: '');
define('SPOTIFY_CLIENT_SECRET', getenv('SPOTIFY_CLIENT_SECRET') ?: '');
define('SPOTIFY_REFRESH_TOKEN', getenv('SPOTIFY_REFRESH_TOKEN') ?: '');

define('LASTFM_API_KEY', getenv('LASTFM_API_KEY') ?: '');
define('LASTFM_USERNAME', getenv('LASTFM_USERNAME') ?: '');

define('COVER_ART_USER_AGENT', getenv('COVER_ART_USER_AGENT') ?: 'Mozilla/5.0 (Linux; Android 8.1.0; X90) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/84.0.4147.89 Mobile Safari/537.36');
