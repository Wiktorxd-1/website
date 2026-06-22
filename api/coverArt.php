<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/spotify_helper.php';

function isLastFmPlaceholderImageUrl($url) {
    if (empty($url)) return true;
    return (strpos($url, '2a96cbd8b46e442fc41c2b86b821562f') !== false);
}

function upscaleLastFmImageUrl($url) {
    return str_replace(['/34s/', '/64s/', '/174s/', '/300x300/'], '/_/', $url);
}

function getCoverArtForTrack($trackName, $artistName) {
    $apiKey = LASTFM_API_KEY;
    $url = 'https://ws.audioscrobbler.com/2.0/?method=track.getInfo&api_key=' . urlencode($apiKey) 
        . '&artist=' . urlencode($artistName) . '&track=' . urlencode($trackName) . '&format=json';
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $response = curl_exec($ch);
    
    $mbid = null;
    $image_url = null;
    $spotify_id = null;
    
    if ($response) {
        $data = json_decode($response, true);
        if (isset($data['track'])) {
            $mbid = $data['track']['mbid'] ?? null;
            
            if (isset($data['track']['url']) && strpos($data['track']['url'], 'spotify.com/track/') !== false) {
                $parts = explode('spotify.com/track/', $data['track']['url']);
                if (isset($parts[1])) {
                    $spotify_id = explode('?', $parts[1])[0];
                }
            }
            
            if (isset($data['track']['album']['image'])) {
                foreach ($data['track']['album']['image'] as $img) {
                    if (isset($img['size']) && ($img['size'] === 'extralarge' || $img['size'] === 'large')) {
                        if (!empty($img['#text']) && !isLastFmPlaceholderImageUrl($img['#text'])) {
                            $image_url = upscaleLastFmImageUrl($img['#text']);
                            break;
                        }
                    }
                }
            }
        }
    }
    
    if (!$image_url && $spotify_id) {
        $accessToken = getSpotifyClientCredentialsToken();
        if ($accessToken) {
            $trackUrl = 'https://api.spotify.com/v1/tracks/' . urlencode($spotify_id);
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $trackUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $accessToken]);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            $spotRes = curl_exec($ch);
            
            if ($spotRes) {
                $spotData = json_decode($spotRes, true);
                if (isset($spotData['album']['images'][0]['url'])) {
                    $image_url = $spotData['album']['images'][0]['url'];
                }
            }
        }
    }
    
    return ['mbid' => $mbid, 'image_url' => $image_url];
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    header('Content-Type: application/json');
    
    $trackName = isset($_GET['track']) ? trim($_GET['track']) : '';
    $artistName = isset($_GET['artist']) ? trim($_GET['artist']) : '';

    if ($trackName === '' || $artistName === '') {
        echo json_encode(['image_url' => null, 'mbid' => null]);
        exit;
    }

    $cacheDir = __DIR__ . '/data';
    $cacheFile = $cacheDir . '/cover_art_cache.json';
    $cacheKey = sha1($trackName . '|' . $artistName);
    $cacheData = [];

    if (is_dir($cacheDir) || @mkdir($cacheDir, 0755, true)) {
        if (file_exists($cacheFile)) {
            $cacheData = json_decode(@file_get_contents($cacheFile), true) ?: [];
        }
    }

    if (isset($cacheData[$cacheKey]) && isset($cacheData[$cacheKey]['image_url'])) {
        echo json_encode(['image_url' => $cacheData[$cacheKey]['image_url'], 'mbid' => $cacheData[$cacheKey]['mbid'] ?? null]);
        exit;
    }

    $result = getCoverArtForTrack($trackName, $artistName);
    if (!empty($result['error'])) {
        echo json_encode(['error' => $result['error']]);
        exit;
    }

    $cacheData[$cacheKey] = [
        'mbid' => $result['mbid'] ?? null,
        'image_url' => $result['image_url'] ?? null,
        'created_at' => time(),
    ];

    @file_put_contents($cacheFile, json_encode($cacheData, JSON_PRETTY_PRINT));

    echo json_encode(['image_url' => $result['image_url'], 'mbid' => $result['mbid'] ?? null]);
}