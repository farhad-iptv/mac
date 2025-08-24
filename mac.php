<?php
// Get stream ID from query parameter
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Missing or invalid stream id");
}
$streamId = intval($_GET['id']);

// Build source URL
$sourceUrl = "http://front-main.eagle-4k.me/play/live.php?mac=00:1A:79:BD:42:AC&stream={$streamId}&extension=.m3u8";

// Step 1: Resolve the redirect to the real backend (with IP)
$ch = curl_init($sourceUrl);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, false);
$response = curl_exec($ch);
$finalUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
curl_close($ch);

if (!$finalUrl) {
    die("Failed to resolve redirect.\n");
}

// Step 2: Extract base URL
$parsed = parse_url($finalUrl);
$baseUrl = $parsed['scheme'] . "://" . $parsed['host'];

// Step 3: Fetch playlist from the final URL
$playlist = file_get_contents($finalUrl);
if (!$playlist) {
    die("Failed to fetch playlist from redirect.\n");
}

// Step 4: Replace relative paths with full URLs (NO proxy.php wrapper)
$updatedPlaylist = preg_replace_callback('/^\/.*\.ts$/m', function ($matches) use ($baseUrl) {
    return $baseUrl . $matches[0];
}, $playlist);

// Step 5: Output
echo $updatedPlaylist;
