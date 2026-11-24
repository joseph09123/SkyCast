<?php
// Get JSON data from an API URL and turn it into a PHP array.
function fetchJson($url)
{
    $options = [
        'http' => [
            'method' => 'GET',
            'timeout' => 12,
            'header' => "User-Agent: SkyCastWeatherApp/1.0\r\n"
        ]
    ];

    $context = stream_context_create($options);
    $response = @file_get_contents($url, false, $context);

    if ($response === false) {
        return null;
    }

    $data = json_decode($response, true);

    if (!is_array($data)) {
        return null;
    }

    return $data;
}

// Convert Celsius to Fahrenheit when the user selects Fahrenheit.
function convertTemperature($celsius, $unit)
{
    if ($unit === 'f') {
        return ($celsius * 9 / 5) + 32;
    }

    return $celsius;
}

// Return a readable description and icon for an Open-Meteo weather code.
function getWeatherInfo($code)
{
    $code = (int)$code;

    if ($code === 0) {
        return ['label' => 'Clear sky', 'icon' => '☀️'];
    } elseif ($code === 1 || $code === 2) {
        return ['label' => 'Mostly clear', 'icon' => '🌤️'];
    } elseif ($code === 3) {
        return ['label' => 'Overcast', 'icon' => '☁️'];
    } elseif ($code === 45 || $code === 48) {
        return ['label' => 'Foggy', 'icon' => '🌫️'];
    } elseif ($code >= 51 && $code <= 57) {
        return ['label' => 'Drizzle', 'icon' => '🌦️'];
    } elseif ($code >= 61 && $code <= 67) {
        return ['label' => 'Rain', 'icon' => '🌧️'];
    } elseif ($code >= 71 && $code <= 77) {
        return ['label' => 'Snow', 'icon' => '❄️'];
    } elseif ($code >= 80 && $code <= 82) {
        return ['label' => 'Rain showers', 'icon' => '🌧️'];
    } elseif ($code >= 85 && $code <= 86) {
        return ['label' => 'Snow showers', 'icon' => '🌨️'];
    } elseif ($code === 95 || $code === 96 || $code === 99) {
        return ['label' => 'Thunderstorm', 'icon' => '⛈️'];
    }

    return ['label' => 'Changing conditions', 'icon' => '🌥️'];
}
