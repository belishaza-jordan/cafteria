<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class WeatherController extends Controller
{
    private $apiKey;
    private $baseUrl = 'https://api.openweathermap.org/data/2.5/weather';

    public function __construct()
    {
        $this->apiKey = config('services.openweathermap.key');
    }

    public function getWeather($city = 'London')
    {
        $cacheKey = "weather_{$city}";

        return Cache::remember($cacheKey, 60 * 30, function () use ($city) {
            try {
                $response = Http::get($this->baseUrl, [
                    'q' => $city,
                    'appid' => $this->apiKey,
                    'units' => 'metric',
                ]);

                if ($response->successful()) {
                    return $response->json();
                }

                return null;
            } catch (\Exception $e) {
                return null;
            }
        });
    }

    public function show($city = 'London')
    {
        $weather = $this->getWeather($city);
        return view('weather.show', compact('weather', 'city'));
    }
}
