<?php
require_once __DIR__ . '/config/settings.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/geocoding.php';
require_once __DIR__ . '/includes/weather.php';
require_once __DIR__ . '/includes/advice.php';

$city = trim($_GET['city'] ?? 'Manila');
$unit = ($_GET['unit'] ?? 'c') === 'f' ? 'f' : 'c';
$error = '';
$location = null;
$weather = null;
$advice = null;

if ($city === '') {
    $city = 'Manila';
}

try {
    $location = getCoordinates($city);
    if (!$location) {
        throw new Exception('We could not find that city. Check the spelling and try again.');
    }

    $weather = getWeather($location['latitude'], $location['longitude']);
    if (!$weather) {
        throw new Exception('Weather information is temporarily unavailable. Please try again.');
    }

    $advice = getAdvice($weather['current']['weather_code']);
} catch (Exception $exception) {
    $error = $exception->getMessage();
}

$weatherInfo = $weather ? getWeatherInfo($weather['current']['weather_code']) : null;
$daily = $weather['daily'] ?? [];
$days = $daily['time'] ?? [];

// Select the page atmosphere using the current Open-Meteo weather code.
$weatherCode = $weather ? (int)$weather['current']['weather_code'] : -1;
if ($weatherCode >= 95) {
    $weatherTheme = 'storm';
} elseif (($weatherCode >= 51 && $weatherCode <= 67) || ($weatherCode >= 80 && $weatherCode <= 82)) {
    $weatherTheme = 'rainy';
} elseif ($weatherCode >= 71 && $weatherCode <= 86) {
    $weatherTheme = 'snowy';
} elseif ($weatherCode === 45 || $weatherCode === 48) {
    $weatherTheme = 'foggy';
} elseif ($weatherCode === 2 || $weatherCode === 3) {
    $weatherTheme = 'cloudy';
} elseif ($weatherCode === 0 || $weatherCode === 1) {
    $weatherTheme = 'sunny';
} else {
    $weatherTheme = 'default';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SkyCast - a simple and beautiful weather forecast dashboard.">
    <title>SkyCast | Weather Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body class="weather-theme-<?= htmlspecialchars($weatherTheme, ENT_QUOTES, 'UTF-8') ?>">
    <div class="background-orb orb-one"></div>
    <div class="background-orb orb-two"></div>
    <div class="background-orb orb-three"></div>

    <main class="page-shell">
        <header class="topbar">
            <a class="brand" href="index.php" aria-label="SkyCast home">
                <span class="brand-icon">☁</span>
                <span>Sky<span>Cast</span></span>
            </a>
            <div class="topbar-right">
                <span class="live-label"><span class="live-dot"></span> LIVE WEATHER</span>
                <span class="date-label"><?= htmlspecialchars(date('l, F j'), ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </header>

        <section class="welcome-row">
            <div>
                <p class="eyebrow">YOUR PERSONAL WEATHER SPACE</p>
                <h1>Weather, made <span>clear.</span></h1>
                <p class="welcome-copy">A little clarity for whatever the sky has planned.</p>
            </div>
            <div class="unit-switch" aria-label="Temperature unit">
                <a class="<?= $unit === 'c' ? 'active' : '' ?>" href="?city=<?= urlencode($city) ?>&unit=c">°C</a>
                <a class="<?= $unit === 'f' ? 'active' : '' ?>" href="?city=<?= urlencode($city) ?>&unit=f">°F</a>
            </div>
        </section>

        <form class="search-form glass" action="index.php" method="GET">
            <span class="search-icon">⌕</span>
            <input type="text" name="city" value="<?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Search for a city..." aria-label="City name" required>
            <input type="hidden" name="unit" value="<?= $unit ?>">
            <button type="submit">Search <span>→</span></button>
        </form>

        <?php if ($error !== ''): ?>
            <div class="error-message glass" role="alert">
                <span>ⓘ</span>
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($weather && $location && $advice && $weatherInfo): ?>
            <?php
                $current = $weather['current'];
                $temperature = convertTemperature($current['temperature_2m'], $unit);
                $feelsLike = convertTemperature($current['apparent_temperature'], $unit);
                $unitSymbol = $unit === 'f' ? '°F' : '°C';
                $dailyUnit = $unit === 'f' ? '°F' : '°C';
            ?>
            <section class="main-grid">
                <article class="current-card glass">
                    <div class="card-topline">
                        <div>
                            <p class="eyebrow">CURRENT WEATHER</p>
                            <h2><?= htmlspecialchars($location['name'], ENT_QUOTES, 'UTF-8') ?><?php if (!empty($location['country'])): ?><span class="country">, <?= htmlspecialchars($location['country'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?></h2>
                            <p class="muted"><?= htmlspecialchars($location['admin1'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <span class="weather-symbol"><?= $weatherInfo['icon'] ?></span>
                    </div>

                    <div class="temperature-row">
                        <div class="temperature"><?= round($temperature) ?><span><?= $unitSymbol ?></span></div>
                        <div class="condition">
                            <strong><?= htmlspecialchars($weatherInfo['label'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <span>Feels like <?= round($feelsLike) . $unitSymbol ?></span>
                        </div>
                    </div>

                    <div class="current-divider"></div>

                    <div class="weather-stats">
                        <div class="stat-item">
                            <span class="stat-icon">💧</span>
                            <div><span class="stat-label">Humidity</span><strong><?= (int)$current['relative_humidity_2m'] ?>%</strong></div>
                        </div>
                        <div class="stat-item">
                            <span class="stat-icon">🌬️</span>
                            <div><span class="stat-label">Wind speed</span><strong><?= round($current['wind_speed_10m']) ?> km/h</strong></div>
                        </div>
                        <div class="stat-item">
                            <span class="stat-icon">🌧️</span>
                            <div><span class="stat-label">Precipitation</span><strong><?= round($current['precipitation'], 1) ?> mm</strong></div>
                        </div>
                    </div>
                    <p class="updated-note">Last weather reading: <?= htmlspecialchars(str_replace('T', ' ', $current['time']), ENT_QUOTES, 'UTF-8') ?></p>
                </article>

                <article class="side-card glass">
                    <div class="section-heading">
                        <div>
                            <p class="eyebrow">A QUICK LOOK</p>
                            <h2>Today's details</h2>
                        </div>
                        <span class="heading-icon">✦</span>
                    </div>
                    <div class="detail-list">
                        <div class="detail-row">
                            <span><span class="detail-emoji">🌅</span> Sunrise</span>
                            <strong><?= isset($daily['sunrise'][0]) ? date('g:i A', strtotime($daily['sunrise'][0])) : '--' ?></strong>
                        </div>
                        <div class="detail-row">
                            <span><span class="detail-emoji">🌇</span> Sunset</span>
                            <strong><?= isset($daily['sunset'][0]) ? date('g:i A', strtotime($daily['sunset'][0])) : '--' ?></strong>
                        </div>
                        <div class="detail-row">
                            <span><span class="detail-emoji">☔</span> Rain chance</span>
                            <strong><?= isset($daily['precipitation_probability_max'][0]) ? (int)$daily['precipitation_probability_max'][0] . '%' : '--' ?></strong>
                        </div>
                        <div class="detail-row">
                            <span><span class="detail-emoji">🌡️</span> Today's range</span>
                            <strong><?= round(convertTemperature($daily['temperature_2m_min'][0], $unit)) ?>° / <?= round(convertTemperature($daily['temperature_2m_max'][0], $unit)) ?>°</strong>
                        </div>
                    </div>
                    <p class="side-note">Small details to help you plan your day.</p>
                </article>
            </section>

            <section class="section-block">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">PLAN AHEAD</p>
                        <h2>5-day forecast</h2>
                    </div>
                    <span class="section-caption">The days ahead, at a glance</span>
                </div>
                <div class="forecast-grid">
                    <?php for ($i = 0; $i < min(5, count($days)); $i++): ?>
                        <?php $dayInfo = getWeatherInfo($daily['weather_code'][$i]); ?>
                        <article class="forecast-card glass">
                            <span class="forecast-day"><?= $i === 0 ? 'Today' : htmlspecialchars(date('D', strtotime($days[$i])), ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="forecast-icon"><?= $dayInfo['icon'] ?></span>
                            <span class="forecast-condition"><?= htmlspecialchars($dayInfo['label'], ENT_QUOTES, 'UTF-8') ?></span>
                            <strong class="forecast-temp"><?= round(convertTemperature($daily['temperature_2m_max'][$i], $unit)) ?>°</strong>
                            <span class="forecast-low"><?= round(convertTemperature($daily['temperature_2m_min'][$i], $unit)) ?>° low</span>
                            <span class="rain-chance">☂ <?= (int)$daily['precipitation_probability_max'][$i] ?>%</span>
                        </article>
                    <?php endfor; ?>
                </div>
            </section>

            <section class="advice-section">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">A LITTLE GUIDANCE</p>
                        <h2>Weather advice</h2>
                    </div>
                </div>
                <article class="advice-card glass">
                    <div class="advice-copy">
                        <span class="advice-tag">YOUR WEATHER TIP</span>
                        <h3><?= htmlspecialchars($advice['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($advice['message'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <div class="advice-art">
                        <img src="assets/images/<?= htmlspecialchars($advice['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($advice['alt'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </article>
            </section>
        <?php else: ?>
            <section class="empty-state glass">
                <span class="empty-icon">☁️</span>
                <h2>Let's check the weather.</h2>
                <p>Search for a city to see its current conditions and forecast.</p>
            </section>
        <?php endif; ?>

        <footer class="footer">
            <span>☁ SkyCast</span>
            <span>Weather data provided by <a href="https://open-meteo.com/" target="_blank" rel="noopener">Open-Meteo</a></span>
        </footer>
    </main>
    <script src="assets/js/script.js"></script>
</body>
</html>
