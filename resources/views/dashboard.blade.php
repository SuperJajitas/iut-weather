<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Weather Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- City search -->
            <div class="bg-white p-6 shadow-sm sm:rounded-lg mb-6">

                <h3 class="text-lg font-semibold mb-4">
                    Search a city
                </h3>

                <form action="{{ route('dashboard') }}" method="GET">
                    <div class="flex gap-2">
                        <x-text-input
                            type="text"
                            name="city"
                            placeholder="Enter a city..."
                            class="flex-1"
                            :value="$city"
                            required
                        />

                        <x-primary-button>
                            Search
                        </x-primary-button>

                        <x-geolocation />
                    </div>
                </form>

                <!-- Current weather -->
                @if ($coordinates && $weather)

                    <div class="mt-8 text-center">

                        <h3 class="text-2xl font-semibold">
                            {{ $coordinates['name'] }},
                            {{ $coordinates['country'] }}
                        </h3>

                        <img
                            src="https://openweathermap.org/img/wn/{{ $weather['weather'][0]['icon'] }}@2x.png"
                            alt="{{ $weather['weather'][0]['description'] }}"
                            class="w-24 h-24 mx-auto"
                        >

                        <p class="text-6xl font-light">
                            {{ round($weather['main']['temp']) }}°
                        </p>

                        <p class="text-lg capitalize mt-2">
                            {{ $weather['weather'][0]['description'] }}
                        </p>

                        <p class="text-gray-500 mt-1">
                            Feels like {{ round($weather['main']['feels_like']) }}°
                        </p>

                        <p class="text-gray-500">
                            Humidity: {{ $weather['main']['humidity'] }}%
                        </p>

                        <!-- Save city actions -->
                        <form
                            action="{{ route('places.store') }}"
                            method="POST"
                            class="mt-4 flex justify-center gap-2"
                        >
                            @csrf

                            <input type="hidden" name="city" value="{{ $coordinates['name'] }}">
                            <input type="hidden" name="latitude" value="{{ $coordinates['latitude'] }}">
                            <input type="hidden" name="longitude" value="{{ $coordinates['longitude'] }}">

                            <x-primary-button>
                                Add to my cities
                            </x-primary-button>

                            <x-secondary-button type="submit" name="favorite" value="1">
                                ☆ Set as favorite
                            </x-secondary-button>
                        </form>

                    </div>

                @elseif ($city)

                    <p class="mt-6">
                        City not found.
                    </p>

                @endif

                <!-- Weather forecast -->
                @if ($forecast)

                    <!-- CSV download -->
                    <div class="mt-6 flex justify-end">
                        <a
                            href="{{ route('weather.export', [
                                'latitude' => $coordinates['latitude'],
                                'longitude' => $coordinates['longitude'],
                            ]) }}"
                            class="px-4 py-2 bg-gray-800 text-white rounded-md"
                        >
                            Download CSV
                        </a>
                    </div>

                    @php
                        $today = now('UTC')->toDateString();
                    @endphp

                    <!-- Today's forecast -->
                    <div class="mt-8 border rounded-xl p-4 min-w-0">

                        <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">
                            Today's forecast
                        </h3>

                        @if (isset($forecast[$today]))

                            <x-forecast-grid :items="$forecast[$today]" />

                        @else

                            <p class="text-gray-500">
                                No remaining forecasts for today.
                            </p>

                        @endif

                    </div>

                    <!-- Upcoming days -->
                    <div class="mt-6 border rounded-xl p-4 min-w-0">

                        <h3 class="text-sm font-semibold text-gray-500 uppercase mb-4">
                            Upcoming days
                        </h3>

                        @foreach ($forecast as $date => $items)

                            @continue($date === $today)

                            @php
                                $dailyWeather = collect($items)->sortBy(function ($item) {
                                    return abs((int) substr($item['dt_txt'], 11, 2) - 12);
                                })->first();

                                $minTemp = collect($items)->min('main.temp_min');
                                $maxTemp = collect($items)->max('main.temp_max');
                            @endphp

                            <details class="border-b py-3">

                                <summary class="cursor-pointer">

                                    <div class="inline-flex items-center gap-4">

                                        <span class="font-semibold">
                                            {{ \Carbon\Carbon::parse($date)->locale('en')->isoFormat('dddd, MMMM D') }}
                                        </span>

                                        <img
                                            src="https://openweathermap.org/img/wn/{{ $dailyWeather['weather'][0]['icon'] }}@2x.png"
                                            alt="{{ $dailyWeather['weather'][0]['description'] }}"
                                            class="w-12 h-12"
                                        >

                                        <span class="text-gray-500">
                                            {{ round($minTemp) }}°
                                        </span>

                                        <span class="font-semibold">
                                            {{ round($maxTemp) }}°
                                        </span>

                                    </div>

                                </summary>

                                <div class="mt-4">

                                    <x-forecast-grid :items="$items" />

                                </div>

                            </details>

                        @endforeach

                    </div>

                    <p class="text-xs text-gray-500 mt-3">
                        Forecasts every 3 hours. All times are in UTC.
                    </p>

                @endif

            </div>

            <!-- Saved cities -->
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-lg font-semibold mb-4">
                    My cities
                </h3>

                @forelse ($places as $place)

                    <div class="border rounded-lg p-4 mb-4">

                        <h4 class="text-xl font-bold">
                            <a href="{{ route('dashboard', [
                                'latitude' => $place->latitude,
                                'longitude' => $place->longitude,
                            ]) }}">
                                {{ $place->name }}
                            </a>
                        </h4>

                        <p>Latitude: {{ $place->latitude }}</p>
                        <p>Longitude: {{ $place->longitude }}</p>

                        <!-- Favorite action -->
                        <form
                            action="{{ route('places.favorite', $place) }}"
                            method="POST"
                            class="mt-4"
                        >
                            @csrf
                            @method('PATCH')

                            <x-secondary-button type="submit">
                                @if ($place->pivot->is_favorite)
                                    ★ Unfavorite
                                @else
                                    ☆ Favorite
                                @endif
                            </x-secondary-button>
                        </form>

                        <!-- Daily report action -->
                        <form
                            action="{{ route('places.daily-report', $place) }}"
                            method="POST"
                            class="mt-4"
                        >
                            @csrf
                            @method('PATCH')

                            <x-secondary-button type="submit">
                                @if ($place->pivot->send_forecast)
                                    Disable daily report
                                @else
                                    Enable daily report
                                @endif
                            </x-secondary-button>
                        </form>

                        <!-- Remove city action -->
                        <form
                            action="{{ route('places.destroy', $place) }}"
                            method="POST"
                            class="mt-4"
                        >
                            @csrf
                            @method('DELETE')

                            <x-danger-button>
                                Remove
                            </x-danger-button>
                        </form>

                    </div>

                @empty

                    <p>No cities have been saved yet.</p>

                @endforelse

            </div>

        </div>
    </div>
</x-app-layout>