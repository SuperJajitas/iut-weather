@props(['items'])

<div class="flex flex-wrap justify-center gap-8 py-6">

    @foreach ($items as $item)

        <div class="w-36 text-center py-4">

            <p class="text-xl font-semibold text-gray-600">
                {{ substr($item['dt_txt'], 11, 5) }}
            </p>

            <img
                src="https://openweathermap.org/img/wn/{{ $item['weather'][0]['icon'] }}@2x.png"
                alt="{{ $item['weather'][0]['description'] }}"
                title="{{ $item['weather'][0]['description'] }}"
                class="w-28 h-28 mx-auto"
            >

            <p class="text-4xl font-semibold">
                {{ round($item['main']['temp']) }}°
            </p>

            <p class="text-sm text-gray-500 mt-2">
                Feels {{ round($item['main']['feels_like']) }}°
            </p>

            <div class="flex items-center justify-center gap-1 mt-4 text-blue-500"
                 title="Probability of precipitation">

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    viewBox="0 0 24 24"
                    fill="currentColor"
                    aria-hidden="true"
                >
                    <path d="M12 2C9 6 4 11 4 16a8 8 0 0016 0c0-5-5-10-8-14z"/>
                </svg>

                <span class="font-medium">
                    {{ round(($item['pop'] ?? 0) * 100) }}%
                </span>

            </div>

        </div>

    @endforeach

</div>