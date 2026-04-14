<?php
$applicationId = '8G25GTST2Y';
$apiKey = 'bcd8a508225d800370c758f7d15c6a19';
$indexName = 'movies';
$query = 'batman';

$url = "https://{$applicationId}-dsn.algolia.net/1/indexes/{$indexName}/query";
$payload = json_encode(['query' => $query, 'hitsPerPage' => 1]);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'X-Algolia-API-Key: ' . $apiKey,
    'X-Algolia-Application-Id: ' . $applicationId,
    'Content-Type: application/json',
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP $httpCode\n";
echo $response . PHP_EOL;
