<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    /**
     * Get live or fallback weather condition for given coordinates
     */
    public function getWeather(float $latitude, float $longitude): array
    {
        try {
            $response = Http::timeout(4)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m',
                'timezone' => 'auto',
            ]);

            if ($response->successful()) {
                $data = $response->json('current');
                $weatherCode = $data['weather_code'] ?? 0;

                return [
                    'source' => 'LIVE_API (Open-Meteo)',
                    'temperature' => $data['temperature_2m'] ?? 28,
                    'humidity' => $data['relative_humidity_2m'] ?? 75,
                    'wind_speed' => $data['wind_speed_10m'] ?? 10,
                    'condition' => $this->interpretWeatherCode($weatherCode),
                    'code' => $weatherCode,
                    'is_adverse' => in_array($weatherCode, [65, 75, 82, 95, 96, 99]),
                ];
            }
        } catch (\Throwable $e) {
            Log::info('Weather API fallback used: ' . $e->getMessage());
        }

        // Deterministic realistic fallback based on coordinate hash
        $hash = abs((int)($latitude * 100 + $longitude * 100));
        $temp = 25 + ($hash % 8);
        $wind = 8 + ($hash % 15);

        return [
            'source' => 'SIMULATED_LOCAL',
            'temperature' => $temp,
            'humidity' => 70 + ($hash % 20),
            'wind_speed' => $wind,
            'condition' => $wind > 18 ? 'Strong Sea Breeze / Windy' : 'Partly Cloudy & Fair',
            'code' => $wind > 18 ? 51 : 2,
            'is_adverse' => $wind > 20,
        ];
    }

    private function interpretWeatherCode(int $code): string
    {
        return match ($code) {
            0 => 'Clear Sky',
            1, 2, 3 => 'Mainly Clear / Partly Cloudy',
            45, 48 => 'Fog / Mist',
            51, 53, 55 => 'Drizzle',
            61, 63, 65 => 'Rain Shower',
            71, 73, 75 => 'Snowfall',
            80, 81, 82 => 'Heavy Rain Shower',
            95, 96, 99 => 'Thunderstorm & Gusts',
            default => 'Moderate Conditions',
        };
    }
}
