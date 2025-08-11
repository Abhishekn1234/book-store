<!DOCTYPE html>
<html>
<head>
    <title>Weather</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .weather-card {
            border-radius: 20px;
            background: #ffffff;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        .weather-icon {
            font-size: 60px;
            margin-bottom: 15px;
        }
        .temp {
            font-size: 2.5rem;
            font-weight: bold;
        }
        .desc {
            font-size: 1.2rem;
            text-transform: capitalize;
            color: #555;
        }
        .details {
            margin-top: 15px;
        }
        .details p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    @if(isset($weatherData['main']))
        <div class="weather-card">
            <div class="weather-icon">☀️</div>
            <h2>Weather in {{ $city }}</h2>
            <div class="desc">{{ $weatherData['weather'][0]['description'] }}</div>
            <div class="temp">{{ $weatherData['main']['temp'] }}°C</div>
            <div class="details">
                <p>💧 Humidity: {{ $weatherData['main']['humidity'] }}%</p>
                <p>💨 Wind Speed: {{ $weatherData['wind']['speed'] }} m/s</p>
            </div>
        </div>
    @else
        <div class="alert alert-danger mt-4">
            Could not fetch weather data.
        </div>
    @endif
</body>
</html>
