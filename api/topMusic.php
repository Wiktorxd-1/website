<?php
header('Content-Type: application/json');
require_once __DIR__ . '/config.php';

$cacheFile = __DIR__ . '/data/top_music_cache.json';

if (file_exists($cacheFile)) {
    $cacheData = json_decode(file_get_contents($cacheFile), true);
    if (
        is_array($cacheData) &&
        isset($cacheData['cached_at'], $cacheData['data']) &&
        (time() - $cacheData['cached_at'] < 24 * 60 * 60) &&
        is_array($cacheData['data']) &&
        isset($cacheData['data']['day']['items'], $cacheData['data']['short']['items'], $cacheData['data']['medium']['items'], $cacheData['data']['long']['items'])
    ) {
        $coverCacheFile = __DIR__ . '/data/cover_art_cache.json';
        if (file_exists($coverCacheFile)) {
            $coverCache = json_decode(file_get_contents($coverCacheFile), true) ?: [];
            $modified = false;
            foreach (['day', 'short', 'medium', 'long'] as $section) {
                if (isset($cacheData['data'][$section]['items']) && is_array($cacheData['data'][$section]['items'])) {
                    foreach ($cacheData['data'][$section]['items'] as &$item) {
                        if (!empty($item['isPlaceholder'])) {
                            $trackName = $item['name'] ?? '';
                            $artistName = $item['artists'][0]['name'] ?? '';
                            $cacheKey = sha1($trackName . '|' . $artistName);
                            if (isset($coverCache[$cacheKey]['image_url'])) {
                                $item['album']['images'][0]['url'] = $coverCache[$cacheKey]['image_url'];
                                $item['isPlaceholder'] = false;
                                $modified = true;
                            }
                        }
                    }
                }
            }
            if ($modified) {
                @file_put_contents($cacheFile, json_encode($cacheData));
            }
        }
        echo json_encode($cacheData['data']);
        exit;
    }
}

$apiKey = LASTFM_API_KEY;
$username = LASTFM_USERNAME;
if (empty($apiKey) || empty($username)) {
    echo json_encode(['error' => 'Last.fm credentials not set.']);
    exit;
}

function getLastFmTracksMulti($apiKey, $username) {
    $mh = curl_multi_init();
    $handles = [];
    $urls = [
        'day' => 'https://ws.audioscrobbler.com/2.0/?method=user.getrecenttracks&user=' . urlencode($username)
            . '&api_key=' . urlencode($apiKey)
            . '&format=json&limit=200&from=' . (time() - 86400),
        'short' => 'https://ws.audioscrobbler.com/2.0/?method=user.gettoptracks&user=' . urlencode($username)
            . '&api_key=' . urlencode($apiKey)
            . '&format=json&limit=24&period=1month',
        'medium' => 'https://ws.audioscrobbler.com/2.0/?method=user.gettoptracks&user=' . urlencode($username)
            . '&api_key=' . urlencode($apiKey)
            . '&format=json&limit=24&period=6month',
        'long' => 'https://ws.audioscrobbler.com/2.0/?method=user.gettoptracks&user=' . urlencode($username)
            . '&api_key=' . urlencode($apiKey)
            . '&format=json&limit=24&period=overall',
    ];
    foreach ($urls as $key => $url) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_multi_add_handle($mh, $ch);
        $handles[$key] = $ch;
    }
    $active = null;
    do {
        $mrc = curl_multi_exec($mh, $active);
    } while ($mrc == CURLM_CALL_MULTI_PERFORM);
    while ($active && $mrc == CURLM_OK) {
        if (curl_multi_select($mh) == -1) {
            usleep(100);
        }
        do {
            $mrc = curl_multi_exec($mh, $active);
        } while ($mrc == CURLM_CALL_MULTI_PERFORM);
    }
    $results = [];
    foreach ($handles as $key => $ch) {
        $content = curl_multi_getcontent($ch);
        $results[$key] = json_decode($content, true);
        curl_multi_remove_handle($mh, $ch);
    }
    curl_multi_close($mh);
    return $results;
}

function mapLastFmTrack($track) {
    $artistName = '';
    if (isset($track['artist'])) {
        if (is_array($track['artist']) && isset($track['artist']['name'])) {
            $artistName = $track['artist']['name'];
        } elseif (is_string($track['artist'])) {
            $artistName = $track['artist'];
        }
    }
    $trackName = $track['name'] ?? '';
    $albumArt = null;
    $trackUrl = $track['url'] ?? '#';
    @require_once __DIR__ . '/coverArt.php';
    $cacheDir = __DIR__ . '/data';
    $cacheFile = $cacheDir . '/cover_art_cache.json';
    $cacheKey = sha1($trackName . '|' . $artistName);
    $resolvedFromCache = false;
    if (isset($track['image']) && is_array($track['image'])) {
        foreach ($track['image'] as $img) {
            if (isset($img['size']) && ($img['size'] === 'extralarge' || $img['size'] === 'large')) {
                if (!empty($img['#text']) && !isLastFmPlaceholderImageUrl($img['#text'])) {
                    $albumArt = upscaleLastFmImageUrl($img['#text']);
                    $resolvedFromCache = true;
                    break;
                }
            }
        }
    }
    if (!$resolvedFromCache && file_exists($cacheFile)) {
        $cacheData = json_decode(file_get_contents($cacheFile), true) ?: [];
        if (isset($cacheData[$cacheKey]['image_url'])) {
            $albumArt = $cacheData[$cacheKey]['image_url'];
            $resolvedFromCache = true;
        }
    }
    return [
        'name' => $trackName,
        'artists' => [
            ['name' => $artistName]
        ],
        'album' => [
            'images' => [
                ['url' => $albumArt ?: 'public/images/emptysong.jpg']
            ]
        ],
        'external_urls' => [
            'lastfm' => $trackUrl
        ],
        'stats' => [
            'playcount' => isset($track['playcount']) ? (int)$track['playcount'] : null
        ],
        'isPlaceholder' => !$resolvedFromCache
    ];
}

function transformLastFmResponse($response) {
    $items = [];
    if (isset($response['toptracks']['track'])) {
        $tracks = $response['toptracks']['track'];
        if (isset($tracks['name'])) {
            $tracks = [$tracks];
        }
        if (is_array($tracks)) {
            foreach ($tracks as $track) {
                $items[] = mapLastFmTrack($track);
            }
        }
    }
    return ['items' => $items];
}

$rawResponses = getLastFmTracksMulti($apiKey, $username);
$dayTracks = [];
if (isset($rawResponses['day']['recenttracks']['track'])) {
    $recent = $rawResponses['day']['recenttracks']['track'];
    if (isset($recent['name'])) {
        $recent = [$recent];
    }
    $grouped = [];
    foreach ($recent as $index => $track) {
        $trackName = $track['name'] ?? '';
        $artistName = '';
        if (isset($track['artist'])) {
            if (is_array($track['artist'])) {
                if (isset($track['artist']['#text'])) {
                    $artistName = $track['artist']['#text'];
                } elseif (isset($track['artist']['name'])) {
                    $artistName = $track['artist']['name'];
                }
            } elseif (is_string($track['artist'])) {
                $artistName = $track['artist'];
            }
        }
        if ($trackName === '' || $artistName === '') {
            continue;
        }
        $groupKey = strtolower($artistName . '|' . $trackName);
        if (!isset($grouped[$groupKey])) {
            $grouped[$groupKey] = [
                'name' => $trackName,
                'artist' => $artistName,
                'url' => $track['url'] ?? '',
                'image' => $track['image'] ?? [],
                'playcount' => 0,
                'first_played_idx' => $index
            ];
        }
        $grouped[$groupKey]['playcount']++;
    }
    uasort($grouped, function($a, $b) {
        if ($b['playcount'] !== $a['playcount']) {
            return $b['playcount'] <=> $a['playcount'];
        }
        return $a['first_played_idx'] <=> $b['first_played_idx'];
    });
    $topRecent = array_slice($grouped, 0, 24);
    foreach ($topRecent as $item) {
        $dayTracks[] = mapLastFmTrack($item);
    }
}

$day = ['items' => $dayTracks];
$short = transformLastFmResponse($rawResponses['short'] ?? []);
$medium = transformLastFmResponse($rawResponses['medium'] ?? []);
$long = transformLastFmResponse($rawResponses['long'] ?? []);

$output = [
    'day' => $day,
    'short' => $short,
    'medium' => $medium,
    'long' => $long
];

if (!is_dir(dirname($cacheFile))) {
    @mkdir(dirname($cacheFile), 0755, true);
}

@file_put_contents($cacheFile, json_encode([
    'cached_at' => time(),
    'data' => $output
]));

echo json_encode($output);