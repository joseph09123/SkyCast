# SkyCast Weather Dashboard

A beginner-friendly PHP weather website with a purple glassmorphism interface.

## Technologies
- PHP 8+
- HTML5
- CSS3
- Vanilla JavaScript
- Open-Meteo Geocoding API
- Open-Meteo Forecast API

## Features
- Search weather by city
- Current temperature and conditions
- Humidity, wind speed, and precipitation
- Five-day forecast
- Sunrise, sunset, and rain probability
- Celsius and Fahrenheit display
- Weather advice with a matching static illustration
- Responsive glassmorphism layout

## Setup with XAMPP
1. Put the `SkyCast` folder inside `C:\xampp\htdocs`.
2. Start Apache in the XAMPP Control Panel.
3. Open `http://localhost/SkyCast/` in your browser.

You can also use PHP's built-in server:
1. Open a terminal in this folder.
2. Run `C:\xampp\php\php.exe -S localhost:8000`.
3. Open `http://localhost:8000`.

## Notes
- An internet connection is required because weather data comes from Open-Meteo.
- No API key or database is required.
- PHP must allow outbound HTTPS requests (`allow_url_fopen` enabled).
- Weather data and forecast availability depend on the Open-Meteo service.

## API documentation
https://open-meteo.com/en/docs
