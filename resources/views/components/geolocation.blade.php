<div x-data="{ loading: false }">

    <x-secondary-button
        type="button"
        x-bind:disabled="loading"
        x-on:click="
            if (!navigator.geolocation) {
                alert('Geolocation is not supported by your browser.');
                return;
            }

            loading = true;

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    window.location.href = '{{ route('dashboard') }}'
                        + '?latitude=' + position.coords.latitude
                        + '&longitude=' + position.coords.longitude;
                },
                (error) => {
                    loading = false;
                    alert(error.message);
                }
            );
        "
    >
        <span x-text="loading ? 'Locating...' : 'My location'"></span>
    </x-secondary-button>

</div>