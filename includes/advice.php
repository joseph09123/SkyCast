<?php

function getAdvice($weatherCode)
{
    $weatherCode = (int)$weatherCode;

    if ($weatherCode >= 95) {
        return [
            'title' => 'Take care during thunderstorms',
            'message' => 'Thunderstorms are possible. Stay in a safe indoor place and avoid open areas.',
            'image' => 'advice-storm.svg',
            'alt' => 'Illustration of a cloud with rain and lightning'
        ];
    } elseif (($weatherCode >= 51 && $weatherCode <= 67) || ($weatherCode >= 80 && $weatherCode <= 82)) {
        return [
            'title' => 'Remember your umbrella',
            'message' => 'Rain is expected or possible. Bring an umbrella if you need to go outside.',
            'image' => 'advice-rainy.svg',
            'alt' => 'Illustration of a purple umbrella in the rain'
        ];
    } elseif ($weatherCode === 0 || $weatherCode === 1) {
        return [
            'title' => 'Enjoy the clear skies',
            'message' => 'It looks bright outside. Drink enough water and consider sun protection when outdoors.',
            'image' => 'advice-sunny.svg',
            'alt' => 'Illustration of a smiling sun'
        ];
    } elseif ($weatherCode === 45 || $weatherCode === 48) {
        return [
            'title' => 'Take extra care in fog',
            'message' => 'Visibility may be reduced. Be cautious when travelling and allow extra time.',
            'image' => 'advice-foggy.svg',
            'alt' => 'Illustration of misty clouds'
        ];
    } elseif ($weatherCode === 3 || $weatherCode === 2) {
        return [
            'title' => 'A cloudy day ahead',
            'message' => 'Clouds are around today. Check the forecast again before making outdoor plans.',
            'image' => 'advice-cloudy.svg',
            'alt' => 'Illustration of soft purple clouds'
        ];
    }

    return [
        'title' => 'Stay ready for changing weather',
        'message' => 'Conditions can change. Check the forecast before heading out.',
        'image' => 'advice-windy.svg',
        'alt' => 'Illustration of wind moving through clouds'
    ];
}
