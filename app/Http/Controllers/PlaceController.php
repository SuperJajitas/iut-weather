<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlaceRequest;
use App\Models\Place;
use App\Models\User;
use App\Services\OpenWeatherService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PlaceController extends Controller
{
    public function store(
        StorePlaceRequest $request,
        OpenWeatherService $weatherService
    ) {
        $latitude = $request->validated('latitude');
        $longitude = $request->validated('longitude');

        // Find the city by coordinates or name
        if ($latitude !== null && $longitude !== null) {
            $coordinates = $weatherService->getCityByCoordinates(
                (float) $latitude,
                (float) $longitude
            );
        } else {
            $coordinates = $weatherService->getCityCoordinates(
                $request->validated('city')
            );
        }

        if (!$coordinates) {
            return back()->withErrors([
                'city' => 'City not found.',
            ]);
        }

        // Find or create the place
        $place = Place::firstOrCreate(
            [
                'latitude' => $coordinates['latitude'],
                'longitude' => $coordinates['longitude'],
            ],
            [
                'name' => $coordinates['name'],
                'slug' => Str::slug($coordinates['name']),
            ]
        );

        // Attach the place to the user
        $request->user()->places()->syncWithoutDetaching([
            $place->id,
        ]);

        // Set the place as favorite if requested
        if ($request->boolean('favorite')) {
            $this->updateFavorite($request->user(), $place, true);
        }

        return back()->with('success', 'City saved successfully.');
    }

    public function destroy(Request $request, Place $place)
    {
        $request->user()->places()->detach($place->id);

        return back()->with('success', 'City removed successfully.');
    }

    public function toggleFavorite(Request $request, Place $place)
    {
        $this->updateFavorite($request->user(), $place);

        return back()->with('success', 'Favorite city updated.');
    }

    public function toggleDailyReport(Request $request, Place $place)
    {
        $user = $request->user();

        $savedPlace = $user->places()->findOrFail($place->id);

        $user->places()->updateExistingPivot(
            $place->id,
            ['send_forecast' => !$savedPlace->pivot->send_forecast]
        );

        return back()->with('success', 'Daily report preference updated.');
    }
    
    private function updateFavorite(
        User $user,
        Place $place,
        bool $forceFavorite = false
    ): void {
        DB::transaction(function () use ($user, $place, $forceFavorite) {
            $user->newQuery()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            $savedPlace = $user->places()->findOrFail($place->id);

            $isFavorite = $savedPlace->pivot->is_favorite;

            foreach ($user->places()->get() as $userPlace) {
                $user->places()->updateExistingPivot(
                    $userPlace->id,
                    ['is_favorite' => false]
                );
            }

            $user->places()->updateExistingPivot(
                $place->id,
                ['is_favorite' => $forceFavorite || !$isFavorite]
            );
        });
    }
}