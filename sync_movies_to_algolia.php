<?php
// sync_movies_to_algolia.php
// Uses curl to push data to Algolia API

require_once __DIR__ . '/vendor/autoload.php';

$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'rjb_lab11';

$applicationId = '8G25GTST2Y';
$writeApiKey = '1e23260f0ac1a9d26949f151ac0380de';
$indexName = 'movies';

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die('MySQL connection failed: ' . $conn->connect_error . PHP_EOL);
}

$sql = 'SELECT id, title, overview, genre, YEAR(release_date) as release_year, vote_average as rating, poster_url FROM moviedb';
$result = $conn->query($sql);

if ($result === false) {
    die('MySQL query failed: ' . $conn->error . PHP_EOL);
}

if ($result->num_rows === 0) {
    echo 'No records found in the movies table.' . PHP_EOL;
    $conn->close();
    exit;
}

$objects = [];

while ($row = $result->fetch_assoc()) {
    $genres = [];
    if (!empty($row['genre'])) {
        if (strpos($row['genre'], ',') !== false) {
            $genres = array_map('trim', explode(',', $row['genre']));
        } else {
            $genres = [trim($row['genre'])];
        }
    }

    $objects[] = [
        'objectID' => $row['id'],
        'title' => $row['title'],
        'overview' => $row['overview'],
        'genre' => $genres,
        'release_year' => $row['release_year'],
        'rating' => $row['rating'],
        'poster_url' => $row['poster_url'],
    ];
}

$conn->close();

// Now push to Algolia using curl
$url = "https://{$applicationId}.algolia.net/1/indexes/{$indexName}/batch";

$data = [
    'requests' => array_map(function($object) {
        return [
            'action' => 'addObject',
            'body' => $object
        ];
    }, $objects)
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'X-Algolia-API-Key: ' . $writeApiKey,
    'X-Algolia-Application-Id: ' . $applicationId,
    'Content-Type: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    echo 'Successfully synced ' . count($objects) . ' movies to Algolia index "' . $indexName . '".' . PHP_EOL;
} else {
    echo 'Error syncing to Algolia: HTTP ' . $httpCode . ' - ' . $response . PHP_EOL;
}
