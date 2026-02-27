<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CallApiService
{
    public function getWeather(string $city)
    {
        $apiKey = config('services.openweather.key');

        if (empty($apiKey)) {
            throw new \Exception('OpenWeather API key is missing.');
        }

        $apiUrl = "https://api.openweathermap.org/data/2.5/weather?q={$city}&units=metric&appid={$apiKey}";

        $response = Http::get($apiUrl);

        if ($response->failed() || $response->json('cod') != 200) {
            return [];
        }

        return $response->json();
    }
}
