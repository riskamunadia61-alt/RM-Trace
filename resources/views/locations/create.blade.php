
<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Add New Location
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Tambahkan data lokasi untuk kebutuhan pengiriman RM Trace.
            </p>
        </div>
    </x-slot>

    @push('styles')
        <link
            rel="stylesheet"
            href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        />
    @endpush

    <div class="w-full min-h-screen bg-sky-50 px-4 py-8 sm:px-6 lg:px-8">
        <div class="w-full max-w-none">

            <div class="w-full rounded-2xl border border-sky-100 bg-white p-6 shadow-sm sm:p-8">

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                        <p class="mb-2 font-semibold">
                            Terdapat kesalahan pada data:
                        </p>

                        <ul class="list-disc space-y-1 pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('locations.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                        <!-- Location Name -->
                        <div class="md:col-span-2">
                            <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                                Location Name *
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                placeholder="Contoh: Singapore Port"
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500"
                            >
                        </div>

                        <!-- City -->
                        <div>
                            <label for="city" class="mb-2 block text-sm font-semibold text-slate-700">
                                City *
                            </label>

                            <input
                                type="text"
                                id="city"
                                name="city"
                                value="{{ old('city') }}"
                                required
                                placeholder="Contoh: Singapore"
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500"
                            >
                        </div>

                        <!-- Country -->
                        <div>
                            <label for="country" class="mb-2 block text-sm font-semibold text-slate-700">
                                Country *
                            </label>

                            <input
                                type="text"
                                id="country"
                                name="country"
                                value="{{ old('country') }}"
                                required
                                placeholder="Contoh: Singapore"
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500"
                            >
                        </div>

                        <!-- Location Type -->
                        <div class="md:col-span-2">
                            <label for="location_type" class="mb-2 block text-sm font-semibold text-slate-700">
                                Location Type
                            </label>

                            <select
                                id="location_type"
                                name="location_type"
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500"
                            >
                                <option value="">Pilih jenis lokasi</option>

                                <option value="seaport" {{ old('location_type') == 'seaport' ? 'selected' : '' }}>
                                    Seaport (Pelabuhan Laut)
                                </option>

                                <option value="airport" {{ old('location_type') == 'airport' ? 'selected' : '' }}>
                                    Airport (Bandara)
                                </option>

                                <option value="warehouse" {{ old('location_type') == 'warehouse' ? 'selected' : '' }}>
                                    Warehouse (Gudang)
                                </option>

                                <option value="distribution_center" {{ old('location_type') == 'distribution_center' ? 'selected' : '' }}>
                                    Distribution Center (Pusat Distribusi)
                                </option>

                                <option value="terminal" {{ old('location_type') == 'terminal' ? 'selected' : '' }}>
                                    Terminal
                                </option>

                                <option value="other" {{ old('location_type') == 'other' ? 'selected' : '' }}>
                                    Other (Lainnya)
                                </option>
                            </select>

                            <p class="mt-1 text-xs text-slate-400">
                                Pilih jenis fasilitas atau tempat yang digunakan dalam proses pengiriman.
                            </p>
                        </div>

                        <!-- Full Address -->
                        <div class="md:col-span-2">
                            <label for="address" class="mb-2 block text-sm font-semibold text-slate-700">
                                Full Address
                            </label>

                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                placeholder="Masukkan alamat lengkap lokasi..."
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500"
                            >{{ old('address') }}</textarea>
                        </div>

                        <!-- Geocoding API -->
                        <div class="md:col-span-2 rounded-xl border border-sky-200 bg-sky-50 p-5">

                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                <div>
                                    <h3 class="font-bold text-slate-800">
                                        Automatic Coordinate Search
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-600">
                                        Cari latitude dan longitude otomatis berdasarkan alamat menggunakan Geoapify API.
                                    </p>
                                </div>

                                <button
                                    type="button"
                                    id="geocodeButton"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    <span id="geocodeButtonText">
                                        <i class="fa-solid fa-location-crosshairs mr-1"></i>
                                        Cari Koordinat
                                    </span>

                                    <span
                                        id="geocodeLoading"
                                        class="hidden"
                                    >
                                        Mencari...
                                    </span>
                                </button>

                            </div>

                            <div
                                id="geocodeMessage"
                                class="mt-4 hidden rounded-lg p-3 text-sm"
                                role="status"
                                aria-live="polite"
                            ></div>

                            <p
                                id="geocodeResult"
                                class="mt-3 hidden text-xs text-slate-600"
                            ></p>

                        </div>

                        <!-- Latitude -->
                        <div>
                            <label for="latitude" class="mb-2 block text-sm font-semibold text-slate-700">
                                Latitude
                            </label>

                            <input
                                type="number"
                                step="any"
                                id="latitude"
                                name="latitude"
                                value="{{ old('latitude') }}"
                                placeholder="Contoh: 1.2644"
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500"
                            >

                            <p class="mt-1 text-xs text-slate-400">
                                Koordinat garis lintang.
                            </p>
                        </div>

                        <!-- Longitude -->
                        <div>
                            <label for="longitude" class="mb-2 block text-sm font-semibold text-slate-700">
                                Longitude
                            </label>

                            <input
                                type="number"
                                step="any"
                                id="longitude"
                                name="longitude"
                                value="{{ old('longitude') }}"
                                placeholder="Contoh: 103.8220"
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500"
                            >

                            <p class="mt-1 text-xs text-slate-400">
                                Koordinat garis bujur.
                            </p>
                        </div>

                        <!-- Interactive Map -->
                        <div class="md:col-span-2">

                            <div class="mb-3 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h3 class="text-lg font-bold text-slate-800">
                                        Select Location on Map
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Klik peta untuk menentukan posisi lokasi atau gunakan pencarian otomatis di atas.
                                    </p>
                                </div>

                                <span class="inline-flex w-fit items-center rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                    <span class="mr-2 h-2 w-2 rounded-full bg-green-500"></span>
                                    OpenStreetMap
                                </span>
                            </div>

                            <div class="overflow-hidden rounded-xl border border-slate-200">
                                <div
                                    id="locationPickerMap"
                                    class="z-0 h-[450px] w-full"
                                ></div>
                            </div>

                            <div class="mt-3 rounded-lg border border-sky-100 bg-sky-50 p-4">
                                <p class="text-sm text-sky-800">
                                    <strong>Petunjuk:</strong>
                                    Klik peta untuk memilih koordinat.
                                    Kamu juga bisa menggeser marker untuk mengubah posisi.
                                </p>

                                <p
                                    id="coordinateStatus"
                                    class="mt-2 text-xs text-slate-600"
                                >
                                    Belum ada koordinat yang dipilih.
                                </p>
                            </div>

                        </div>

                    </div>

                    <!-- Buttons -->
                    <div class="mt-8 flex flex-col justify-end gap-3 border-t border-slate-100 pt-6 sm:flex-row">

                        <a
                            href="{{ route('locations.index') }}"
                            class="rounded-xl border border-slate-300 px-5 py-3 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="rounded-xl bg-green-600 px-5 py-3 text-sm font-semibold text-white shadow-md transition hover:bg-green-700"
                        >
                            Save Location
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

    @push('scripts')

        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const mapElement = document.getElementById('locationPickerMap');

                if (!mapElement || !window.L) {
                    console.error('Leaflet belum berhasil dimuat.');
                    return;
                }

                const latitudeInput = document.getElementById('latitude');
                const longitudeInput = document.getElementById('longitude');

                const cityInput = document.getElementById('city');
                const countryInput = document.getElementById('country');
                const addressInput = document.getElementById('address');

                const coordinateStatus = document.getElementById('coordinateStatus');

                const geocodeButton = document.getElementById('geocodeButton');
                const geocodeButtonText = document.getElementById('geocodeButtonText');
                const geocodeLoading = document.getElementById('geocodeLoading');
                const geocodeMessage = document.getElementById('geocodeMessage');
                const geocodeResult = document.getElementById('geocodeResult');

                const csrfToken = document.querySelector(
                    'input[name="_token"]'
                ).value;

                const initialLat = parseFloat(latitudeInput.value);
                const initialLng = parseFloat(longitudeInput.value);

                const hasInitialCoordinates =
                    Number.isFinite(initialLat) &&
                    Number.isFinite(initialLng) &&
                    initialLat >= -90 &&
                    initialLat <= 90 &&
                    initialLng >= -180 &&
                    initialLng <= 180;

                const defaultPosition = hasInitialCoordinates
                    ? [initialLat, initialLng]
                    : [1.2644, 103.8220];

                const map = L.map('locationPickerMap').setView(
                    defaultPosition,
                    hasInitialCoordinates ? 13 : 5
                );

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors',
                    maxZoom: 19
                }).addTo(map);

                let marker = null;

                // Memperbarui koordinat dan marker.
                function updateLocation(lat, lng) {

                    latitudeInput.value = lat.toFixed(7);
                    longitudeInput.value = lng.toFixed(7);

                    coordinateStatus.textContent =
                        'Latitude: ' + lat.toFixed(7) +
                        ' | Longitude: ' + lng.toFixed(7);

                    if (marker) {

                        marker.setLatLng([lat, lng]);

                    } else {

                        marker = L.marker([lat, lng], {
                            draggable: true
                        }).addTo(map);

                        marker.on('dragend', function (event) {

                            const position = event.target.getLatLng();

                            updateLocation(
                                position.lat,
                                position.lng
                            );

                        });

                    }
                }

                // Menampilkan koordinat awal.
                if (hasInitialCoordinates) {
                    updateLocation(initialLat, initialLng);
                }

                // Klik peta untuk memilih koordinat manual.
                map.on('click', function (event) {

                    updateLocation(
                        event.latlng.lat,
                        event.latlng.lng
                    );

                });

                // Memperbarui marker ketika koordinat diubah manual.
                function updateFromInputs() {

                    const lat = parseFloat(latitudeInput.value);
                    const lng = parseFloat(longitudeInput.value);

                    if (
                        !Number.isFinite(lat) ||
                        !Number.isFinite(lng) ||
                        lat < -90 ||
                        lat > 90 ||
                        lng < -180 ||
                        lng > 180
                    ) {
                        return;
                    }

                    updateLocation(lat, lng);
                    map.setView([lat, lng], 13);
                }

                latitudeInput.addEventListener('change', updateFromInputs);
                longitudeInput.addEventListener('change', updateFromInputs);

                // Menampilkan pesan hasil pencarian.
                function showGeocodeMessage(message, type) {

                    geocodeMessage.classList.remove(
                        'hidden',
                        'bg-green-100',
                        'text-green-800',
                        'bg-red-100',
                        'text-red-800',
                        'bg-amber-100',
                        'text-amber-800'
                    );

                    if (type === 'success') {
                        geocodeMessage.classList.add(
                            'bg-green-100',
                            'text-green-800'
                        );
                    } else if (type === 'warning') {
                        geocodeMessage.classList.add(
                            'bg-amber-100',
                            'text-amber-800'
                        );
                    } else {
                        geocodeMessage.classList.add(
                            'bg-red-100',
                            'text-red-800'
                        );
                    }

                    geocodeMessage.textContent = message;
                }

                // Pencarian koordinat menggunakan Geoapify.
                geocodeButton.addEventListener('click', async function () {

                    const city = cityInput.value.trim();
                    const country = countryInput.value.trim();
                    const address = addressInput.value.trim();

                    if (!city || !country) {

                        showGeocodeMessage(
                            'Silakan isi City dan Country terlebih dahulu.',
                            'warning'
                        );

                        return;
                    }

                    geocodeButton.disabled = true;
                    geocodeButtonText.classList.add('hidden');
                    geocodeLoading.classList.remove('hidden');

                    geocodeMessage.classList.add('hidden');
                    geocodeResult.classList.add('hidden');

                    try {

                        const response = await fetch(
                            @json(route('locations.geocode')),
                            {
                                method: 'POST',

                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken
                                },

                                body: JSON.stringify({
                                    address: address,
                                    city: city,
                                    country: country
                                })
                            }
                        );

                        const result = await response.json();

                        if (!response.ok || !result.success) {

                            throw new Error(
                                result.message ||
                                'Pencarian koordinat gagal.'
                            );
                        }

                        const latitude = Number(result.data.latitude);
                        const longitude = Number(result.data.longitude);

                        if (
                            !Number.isFinite(latitude) ||
                            !Number.isFinite(longitude)
                        ) {
                            throw new Error(
                                'Koordinat yang diterima tidak valid.'
                            );
                        }

                        // Mengisi input koordinat otomatis.
                        updateLocation(latitude, longitude);

                        // Memindahkan peta ke lokasi hasil pencarian.
                        map.setView(
                            [latitude, longitude],
                            15,
                            { animate: true }
                        );

                        geocodeResult.textContent =
                            'Alamat hasil pencarian: ' +
                            result.data.formatted;

                        geocodeResult.classList.remove('hidden');

                        showGeocodeMessage(
                            'Koordinat berhasil ditemukan menggunakan Geoapify API.',
                            'success'
                        );

                    } catch (error) {

                        console.error('Geoapify error:', error);

                        showGeocodeMessage(
                            error.message ||
                            'Terjadi kesalahan saat mencari koordinat.',
                            'error'
                        );

                    } finally {

                        geocodeButton.disabled = false;
                        geocodeButtonText.classList.remove('hidden');
                        geocodeLoading.classList.add('hidden');

                    }

                });

                setTimeout(function () {
                    map.invalidateSize();
                }, 300);

            });
        </script>

    @endpush

</x-app-layout>
