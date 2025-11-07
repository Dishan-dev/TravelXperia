<?php
header('Content-Type: application/json');

$query = trim($_GET['q'] ?? '');

if (empty($query)) {
    http_response_code(400);
    echo json_encode(['error' => 'Search query is missing.']);
    exit;
}

// The API endpoint from Nominatim
$apiUrl = 'https://nominatim.openstreetmap.org/search?format=json&q=' . urlencode($query);

// Initialize cURL session
$ch = curl_init();

// Set cURL options
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);


curl_setopt($ch, CURLOPT_USERAGENT, 'TravelXperia/1.0 (dshnz029@gmail.com)');

// Execute the request
$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// Close cURL session
curl_close($ch);

// Check for errors and forward the response
if ($httpcode >= 200 && $httpcode < 300) {
    echo $response;
} else {
    http_response_code(502); // Bad Gateway
    echo json_encode(['error' => 'Failed to fetch data from the geocoding service.']);
}
?>