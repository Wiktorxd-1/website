<?php
require_once __DIR__ . '/config.php';

function getSpotifyAccessToken() {
    $tokenFile = __DIR__ . '/data/spotify_token.json';
    
    if (file_exists($tokenFile)) {
        $data = json_decode(@file_get_contents($tokenFile), true);
        if (isset($data['access_token']) && isset($data['expires_at']) && time() < $data['expires_at']) {
            return $data['access_token'];
        }
    }
    
    $clientId = SPOTIFY_CLIENT_ID;
    $clientSecret = SPOTIFY_CLIENT_SECRET;
    $refreshToken = SPOTIFY_REFRESH_TOKEN;
    
    if (empty($clientId) || empty($clientSecret) || empty($refreshToken)) {
        return null;
    }
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://accounts.spotify.com/api/token');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'grant_type' => 'refresh_token',
        'refresh_token' => $refreshToken
    ]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Basic ' . base64_encode($clientId . ':' . $clientSecret),
        'Content-Type: application/x-www-form-urlencoded'
    ]);
    
    $result = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    
    if ($status === 200) {
        $resData = json_decode($result, true);
        $accessToken = $resData['access_token'];
        $expiresIn = $resData['expires_in'];
        
        if (!is_dir(dirname($tokenFile))) {
            @mkdir(dirname($tokenFile), 0755, true);
        }
        
        @file_put_contents($tokenFile, json_encode([
            'access_token' => $accessToken,
            'expires_at' => time() + $expiresIn - 60
        ]));
        
        return $accessToken;
    }
    
    return null;
}

function getSpotifyClientCredentialsToken() {
    $tokenFile = __DIR__ . '/data/spotify_client_token.json';
    
    if (file_exists($tokenFile)) {
        $data = json_decode(@file_get_contents($tokenFile), true);
        if (isset($data['access_token']) && isset($data['expires_at']) && time() < $data['expires_at']) {
            return $data['access_token'];
        }
    }
    
    $clientId = SPOTIFY_CLIENT_ID;
    $clientSecret = SPOTIFY_CLIENT_SECRET;
    
    if (empty($clientId) || empty($clientSecret)) {
        return null;
    }
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://accounts.spotify.com/api/token');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'grant_type' => 'client_credentials'
    ]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Basic ' . base64_encode($clientId . ':' . $clientSecret),
        'Content-Type: application/x-www-form-urlencoded'
    ]);
    
    $result = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    
    if ($status === 200) {
        $resData = json_decode($result, true);
        $accessToken = $resData['access_token'];
        $expiresIn = $resData['expires_in'];
        
        if (!is_dir(dirname($tokenFile))) {
            @mkdir(dirname($tokenFile), 0755, true);
        }
        
        @file_put_contents($tokenFile, json_encode([
            'access_token' => $accessToken,
            'expires_at' => time() + $expiresIn - 60
        ]));
        
        return $accessToken;
    }
    
    return null;
}