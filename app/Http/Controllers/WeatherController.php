<?php

namespace App\Http\Controllers;

use App\Exports\ForecastExport;
use App\Services\OpenWeatherService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class WeatherController extends Controller
{
    public function index(Request $request, OpenWeatherService $weatherService)
    {
        $request->validate([
            'city' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
        ]);

        $places = $request->user()->places;

        $city = $request->query('city');
        $latitude = $request->query('latitude');
        $longitude = $request->query('longitude');

        $coordinates = null;
        $weather = null;
        $forecast = null;

        // Search by coordinates
        if ($latitude !== null && $longitude !== null) {
            $coordinates = $weatherService->getCityByCoordinates(
                (float) $latitude,
                (float) $longitude
            );

            if ($coordinates) {
                $city = $coordinates['name'];
            }
        }

        // Search by city name
        elseif ($city) {
            $coordinates = $weatherService->getCityCoordinates($city);
        }

        // Retrieve weather data
        if ($coordinates) {
            $weather = $weatherService->getCurrentWeatherByCoordinates(
                $coordinates['latitude'],
                $coordinates['longitude']
            );

            $forecastData = $weatherService->getForecastByCoordinates(
                $coordinates['latitude'],
                $coordinates['longitude']
            );

            $forecast = $weatherService->groupForecastByDay($forecastData);
        }

        return view('dashboard', compact(
            'places',
            'city',
            'coordinates',
            'weather',
            'forecast'
        ));
    }

    public function export(Request $request, OpenWeatherService $weatherService)
    {
        // Validate city coordinates
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        // Retrieve weather forecast
        $forecast = $weatherService->getForecastByCoordinates(
            (float) $validated['latitude'],
            (float) $validated['longitude']
        );

        // Prepare daily forecast data
        $dailyForecast = $weatherService->getDailyForecast($forecast);

        // Generate the CSV filename
        $filename = 'forecast-' . Str::slug($forecast['city']['name']) . '.csv';

        // Download the CSV file
        return Excel::download(
            new ForecastExport($dailyForecast),
            $filename,
            \Maatwebsite\Excel\Excel::CSV
        );
    }
}