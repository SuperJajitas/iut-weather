<?php

namespace App\Console\Commands;

use App\Services\OpenWeatherService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('weather:current {city}')]
#[Description('Display the current weather for a city')]
class CurrentWeather extends Command
{
    public function handle(OpenWeatherService $weatherService): int
    {
        $city = $this->argument('city');

        $coordinates = $weatherService->getCityCoordinates($city);

        if (!$coordinates) {
            $this->error('City not found.');

            return self::FAILURE;
        }

        $weather = $weatherService->getCurrentWeatherByCoordinates(
            $coordinates['latitude'],
            $coordinates['longitude']
        );

        $this->info('City: ' . $coordinates['name']);
        $this->line('Temperature: ' . $weather['main']['temp'] . '°C');
        $this->line('Weather: ' . $weather['weather'][0]['description']);
        $this->line('Humidity: ' . $weather['main']['humidity'] . '%');

        return self::SUCCESS;
    }
}