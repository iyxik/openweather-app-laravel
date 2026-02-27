<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App</title>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body>
    <div class="container">
        <h1>Weather App</h1>

        <label class="label" for="city">Enter city name</label>
        <form method="GET" action="{{ route('weather') }}">
            <input
                type="text"
                name="city"
                class="input"
                placeholder="e.g., London"
                id="city"
                autocomplete="off"
                value="{{ old('city', $city) }}" />
            <button type="submit" class="btn">Get Weather</button>
        </form>

        @if ($error)
        <div class="alert" style="color: red; margin-top: 1.5rem;">
            {{ $error }}
        </div>
        @elseif (!empty($weatherData))
        <h2>Weather in {{ $weatherData['name'] }}, {{ $weatherData['sys']['country'] ?? '' }}</h2>

        <table class="weather-table">
            <tr>
                <th>Temperature</th>
                <td>{{ $weatherData['main']['temp'] }} °C</td>
            </tr>

            <tr>
                <th>Weather</th>
                <td>{{ ucfirst($weatherData['weather'][0]['description']) }}</td>
            </tr>
            <tr>
                <th>Humidity</th>
                <td>{{ $weatherData['main']['humidity'] }}%</td>
            </tr>
            <tr>
                <th>Wind Speed</th>
                <td>{{ $weatherData['wind']['speed'] }} m/s</td>
            </tr>

        </table>
        @endif
    </div>
</body>

</html>