<?php
header('Content-Type: application/json');

$discordUserId = '697047593334603837';
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api.lanyard.rest/v1/users/' . $discordUserId);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
$result = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

$response = [
    'isPlayingNow' => false,
    'isPaused' => false,
    'progessMs' => 0,
    'track' => null
];

if ($status === 200 && !empty($result)) {
    $data = json_decode($result, true);
    if (isset($data['success']) && $data['success'] && isset($data['data'])) {
        $lanyard = $data['data'];
        if (isset($lanyard['listening_to_spotify']) && $lanyard['listening_to_spotify'] && isset($lanyard['spotify'])) {
            $spotify = $lanyard['spotify'];
            
            $albumUrl = 'https://open.spotify.com/search/' . urlencode($spotify['album']);
            $artists = [];
            $rawArtists = explode(';', $spotify['artist']);
            foreach ($rawArtists as $artName) {
                $trimmedArt = trim($artName);
                $artists[] = [
                    'name' => $trimmedArt,
                    'external_urls' => [
                        'spotify' => 'https://open.spotify.com/search/' . urlencode($trimmedArt)
                    ]
                ];
            }
            
            $durationMs = 0;
            if (isset($spotify['timestamps']['end']) && isset($spotify['timestamps']['start'])) {
                $durationMs = $spotify['timestamps']['end'] - $spotify['timestamps']['start'];
            }
            
            $progressMs = 0;
            if (isset($spotify['timestamps']['start'])) {
                $progressMs = round(microtime(true) * 1000) - $spotify['timestamps']['start'];
                if ($durationMs > 0) {
                    $progressMs = max(0, min($progressMs, $durationMs));
                } else {
                    $progressMs = max(0, $progressMs);
                }
            }
            
            $response['isPlayingNow'] = true;
            $response['progessMs'] = $progressMs;
            $response['track'] = [
                'name' => $spotify['song'],
                'album' => [
                    'name' => $spotify['album'],
                    'images' => [
                        ['url' => $spotify['album_art_url']]
                    ],
                    'external_urls' => ['spotify' => $albumUrl]
                ],
                'external_urls' => [
                    'spotify' => isset($spotify['track_id']) ? 'https://open.spotify.com/track/' . $spotify['track_id'] : '#'
                ],
                'duration_ms' => $durationMs,
                'artists' => $artists
            ];
        }
    }
}

echo json_encode($response);