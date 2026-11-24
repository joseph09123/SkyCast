<?php
// Get current conditions and a five-day forecast for a location.
function getWeather($latitude, $longitude)
{
    $url = WEATHER_API_URL . '?' . http_build_query([
        'latitude' => $latitude,
        'longitude' => $longitude,
        'current' => 'temperature_2m,relative_humidity_2m,apparent_temperature,precipitation,weather_code,wind_speed_10m',
        'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max,sunrise,sunset',
        'forecast_days' => FORECAST_DAYS,
        'timezone' => 'auto'
    ]);

    return fetchJson($url);
}
