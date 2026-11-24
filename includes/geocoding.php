<?php
// Search for a city and return its coordinates.
function getCoordinates($city)
{
    $url = GEOCODING_API_URL . '?' . http_build_query([
        'name' => $city,
        'count' => 1,
        'language' => 'en',
        'format' => 'json'
    ]);

    $data = fetchJson($url);

    if (!$data || empty($data['results'][0])) {
        return null;
    }

    $place = $data['results'][0];

    return [
        'name' => $place['name'] ?? $city,
        'country' => $place['country'] ?? '',
        'admin1' => $place['admin1'] ?? '',
        'latitude' => $place['latitude'],
        'longitude' => $place['longitude']
    ];
}
