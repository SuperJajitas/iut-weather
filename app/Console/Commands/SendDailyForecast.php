<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\DailyForecastNotification;
use App\Services\OpenWeatherService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('weather:send-daily-forecast')]
#[Description('Send daily weather forecasts to subscribed users')]
class SendDailyForecast extends Command
{
    public function handle(OpenWeatherService $weatherService): int
    {
        $users = User::all();

        foreach ($users as $user) {
            $places = $user->places()
                ->wherePivot('send_forecast', true)
                ->get();

            foreach ($places as $place) {
                $forecast = $weatherService->getForecastByCoordinates(
                    $place->latitude,
                    $place->longitude
                );

                $dailyForecast = $weatherService->getDailyForecast($forecast);

                $user->notify(
                    new DailyForecastNotification(
                        $place->name,
                        $dailyForecast
                    )
                );

                $this->info(
                    'Forecast sent to ' . $user->email . ' for ' . $place->name
                );
            }
        }

        return self::SUCCESS;
    }
}