<?php
header('Content-Type: application/json');
require_once __DIR__ . '/spotify_helper.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => "Missing 'id' query parameter."]);
    exit;
}

$accessToken = getSpotifyClientCredentialsToken();
if (!$accessToken) {
    echo json_encode(['error' => 'Spotify credentials not set.']);
    exit;
}

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api.spotify.com/v1/tracks/' . urlencode($id));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $accessToken
]);

$result = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);


if ($status === 200) {
    echo $result;
} else {
    http_response_code($status);
    echo json_encode(['error' => 'Could not retrieve track.']);
}