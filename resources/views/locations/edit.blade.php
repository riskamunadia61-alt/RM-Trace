
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Edit Location
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Perbarui informasi dan koordinat lokasi di RM Trace.
                </p>
            </div>

            <a href="{{ route('locations.index') }}"
               class="px-5 py-3 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-semibold transition">
                ← Back to Locations
            </a>
        </div>
    </x-slot>

    @push('styles')
        <link
            rel="stylesheet"
            href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        />

        <style>
            #locationPickerMap {
                width: 100%;
                height: 450px;
                min-height: 450px;
                background: #e2e8f0;
                z-index: 0;
            }

            .leaflet-container {
                font-family: inherit;
            }
        </style>
    @endpush

    <div class="w-full px-4 py-8 sm:px-6 lg:px-8 bg-sky-50 min-h-screen">
        <div class="w-full">

            <div class="bg-white rounded-2xl shadow-sm border border-sky-100 p-6 sm:p-8">

                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
                        <p class="font-semibold mb-2">
                            Terdapat kesalahan:
                        </p>

                        <ul class="list-disc pl-5 text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('locations.update', $location) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @php
                        $selectedType = old('location_type', $location->location_type);
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Location Name -->
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                                Location Name *
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $location->name) }}"
                                required
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500"
                            >
                        </div>

                        <!-- City -->
                        <div>
                            <label for="city" class="block text-sm font-semibold text-slate-700 mb-2">
                                City *
                            </label>

                            <input
                                type="text"
                                id="city"
                                name="city"
                                value="{{ old('city', $location->city) }}"
                                required
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500"
                            >
                        </div>

                        <!-- Country -->
                        <div>
                            <label for="country" class="block text-sm font-semibold text-slate-700 mb-2">
                                Country *
                            </label>

                            <input
                                type="text"
                                id="country"
                                name="country"
                                value="{{ old('country', $location->country) }}"
                                required
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500"
                            >
                        </div>

                        <!-- Location Type -->
                        <div class="md:col-span-2">
                            <label for="location_type" class="block text-sm font-semibold text-slate-700 mb-2">
                                Location Type
                            </label>

                            <select
                                id="location_type"
                                name="location_type"
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500"
                            >
                                <option value="">Pilih jenis lokasi</option>

                                <option value="seaport" {{ $selectedType == 'seaport' ? 'selected' : '' }}>
                                    Seaport (Pelabuhan Laut)
                                </option>

                                <option value="airport" {{ $selectedType == 'airport' ? 'selected' : '' }}>
                                    Airport (Bandara)
                                </option>

                                <option value="warehouse" {{ $selectedType == 'warehouse' ? 'selected' : '' }}>
                                    Warehouse (Gudang)
                                </option>

                                <option value="distribution_center" {{ $selectedType == 'distribution_center' ? 'selected' : '' }}>
                                    Distribution Center (Pusat Distribusi)
                                </option>

                                <option value="terminal" {{ $selectedType == 'terminal' ? 'selected' : '' }}>
                                    Terminal
                                </option>

                                <option value="other" {{ $selectedType == 'other' ? 'selected' : '' }}>
                                    Other (Lainnya)
                                </option>

                                @if ($selectedType === 'Sea Port')
                                    <option value="Sea Port" selected>
                                        Sea Port (Data Lama)
                                    </option>
                                @endif
                            </select>
                        </div>

                        <!-- Address -->
                        <div class="md:col-span-2">
                            <label for="address" class="block text-sm font-semibold text-slate-700 mb-2">
                                Full Address
                            </label>

                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                placeholder="Masukkan alamat lengkap lokasi..."
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500"
                            >{{ old('address', $location->address) }}</textarea>
                        </div>

                        <!-- Geoapify Automatic Search -->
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
                                        Cari Koordinat
                                    </span>

                                    <span id="geocodeLoading" class="hidden">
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
                            <label for="latitude" class="block text-sm font-semibold text-slate-700 mb-2">
                                Latitude
                            </label>

                            <input
                                type="number"
                                step="any"
                                id="latitude"
                                name="latitude"
                                value="{{ old('latitude', $location->latitude) }}"
                                placeholder="Contoh: 1.2644"
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500"
                            >

                            <p class="text-xs text-slate-400 mt-1">
                                Koordinat garis lintang.
                            </p>
                        </div>

                        <!-- Longitude -->
                        <div>
                            <label for="longitude" class="block text-sm font-semibold text-slate-700 mb-2">
                                Longitude
                            </label>

                            <input
                                type="number"
                                step="any"
                                id="longitude"
                                name="longitude"
                                value="{{ old('longitude', $location->longitude) }}"
                                placeholder="Contoh: 103.8220"
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500"
                            >

                            <p class="text-xs text-slate-400 mt-1">
                                Koordinat garis bujur.
                            </p>
                        </div>

                        <!-- Interactive Map -->
                        <div class="md:col-span-2">

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
                                <div>
                                    <h3 class="text-lg font-bold text-slate-800">
                                        Update Location on Map
                                    </h3>

                                    <p class="text-sm text-slate-500 mt-1">
                                        Klik peta, geser marker, atau gunakan pencarian otomatis untuk mengubah posisi lokasi.
                                    </p>
                                </div>

                                <span class="inline-flex w-fit items-center rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                    <span class="mr-2 h-2 w-2 rounded-full bg-green-500"></span>
                                    OpenStreetMap
                                </span>
                            </div>

                            <div class="overflow-hidden rounded-xl border border-slate-200">
                                <div id="locationPickerMap"></div>
                            </div>

                            <div class="mt-3 rounded-lg bg-sky-50 border border-sky-100 p-3">
                                <p class="text-sm text-sky-800">
                                    <strong>Petunjuk:</strong>
                                    Klik peta untuk memilih koordinat baru.
                                    Kamu juga bisa menggeser marker untuk mengubah posisi.
                                </p>

                                <p id="coordinateStatus" class="mt-2 text-xs text-slate-600">
                                    Memuat koordinat lokasi...
                                </p>
                            </div>

                        </div>

                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col sm:flex-row justify-end gap-3 mt-8 pt-6 border-t border-slate-100">

                        <a href="{{ route('locations.index') }}"
                           class="px-5 py-3 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-center font-semibold text-sm transition">
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="px-5 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white font-semibold text-sm shadow-md transition"
                        >
                            Update Location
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

                if (!mapElement || !window.L) {
                    console.error('Elemen peta atau Leaflet tidak ditemukan.');
                    return;
                }

                const csrfInput = document.querySelector('input[name="_token"]');

                if (!csrfInput) {
                    console.error('CSRF token tidak ditemukan.');
                    return;
                }

                const csrfToken = csrfInput.value;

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

                const map = L.map(mapElement, {
                    zoomControl: true
                }).setView(
                    defaultPosition,
                    hasInitialCoordinates ? 13 : 5
                );

                const tileLayer = L.tileLayer(
                    'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
                    {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                        maxZoom: 19
                    }
                );

                tileLayer.addTo(map);

                tileLayer.on('tileerror', function (event) {
                    console.error('Gambar peta gagal dimuat:', event);
                    coordinateStatus.textContent =
                        'Gambar peta gagal dimuat. Periksa koneksi internet.';
                });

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

                // Menampilkan koordinat yang sudah tersimpan.
                if (hasInitialCoordinates) {

                    updateLocation(initialLat, initialLng);

                } else {

                    coordinateStatus.textContent =
                        'Belum ada koordinat. Klik peta untuk menentukan posisi.';
                }

                // Klik peta untuk memilih koordinat manual.
                map.on('click', function (event) {

                    updateLocation(
                        event.latlng.lat,
                        event.latlng.lng
                    );

                });

                // Memperbarui peta ketika koordinat diubah manual.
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

                // Menampilkan pesan Geoapify.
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

                // Pencarian koordinat otomatis menggunakan Geoapify.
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
                            !Number.isFinite(longitude) ||
                            latitude < -90 ||
                            latitude > 90 ||
                            longitude < -180 ||
                            longitude > 180
                        ) {

                            throw new Error(
                                'Koordinat yang diterima tidak valid.'
                            );
                        }

                        // Mengisi latitude dan longitude.
                        updateLocation(latitude, longitude);

                        // Memindahkan peta ke hasil pencarian.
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
                            'Tidak dapat terhubung ke Geoapify. Periksa koneksi internet dan coba kembali.',
                            'error'
                        );

                    } finally {

                        geocodeButton.disabled = false;

                        geocodeButtonText.classList.remove('hidden');
                        geocodeLoading.classList.add('hidden');

                    }

                });

                // Memastikan ukuran peta sesuai setelah halaman tampil.
                setTimeout(function () {
                    map.invalidateSize();
                }, 500);

                window.addEventListener('load', function () {
                    map.invalidateSize();
                });

            });
        </script>

    @endpush

</x-app-layout>
