
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Dashboard Customer
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Pantau seluruh perjalanan pengiriman kamu melalui RM Trace.
                </p>
            </div>

            <a href="{{ route('notifications.index') }}"
               class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-700 transition">
                Lihat Notifikasi
            </a>
        </div>
    </x-slot>

    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-7">

        {{-- WELCOME --}}
        <div class="rounded-2xl bg-gradient-to-r from-emerald-600 to-sky-500 p-6 sm:p-8 text-white shadow-lg">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                <div>
                    <p class="text-sm text-white/80 font-medium">
                        SELAMAT DATANG DI RM TRACE
                    </p>

                    <h1 class="text-2xl sm:text-3xl font-extrabold mt-2">
                        Halo, {{ auth()->user()->name }}!
                    </h1>

                    <p class="text-sm sm:text-base text-white/85 mt-3 max-w-2xl">
                        Pantau status, lokasi, dan perkembangan seluruh pengiriman
                        barang kamu dalam satu dashboard.
                    </p>
                </div>

                <div class="text-5xl opacity-90">
                    🌍
                </div>
            </div>
        </div>

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500 font-medium">Total Shipment</p>
                        <h3 class="text-3xl font-extrabold text-slate-800 mt-2">
                            {{ $totalShipments }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-sky-100 flex items-center justify-center text-2xl">
                        📦
                    </div>
                </div>
                <p class="text-xs text-slate-400 mt-4">
                    Seluruh pengiriman milik kamu
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500 font-medium">Dalam Perjalanan</p>
                        <h3 class="text-3xl font-extrabold text-sky-600 mt-2">
                            {{ $inTransitShipments }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-sky-100 flex items-center justify-center text-2xl">
                        🚚
                    </div>
                </div>
                <p class="text-xs text-slate-400 mt-4">
                    Shipment berstatus IN TRANSIT
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500 font-medium">Sudah Diterima</p>
                        <h3 class="text-3xl font-extrabold text-emerald-600 mt-2">
                            {{ $deliveredShipments }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center text-2xl">
                        ✅
                    </div>
                </div>
                <p class="text-xs text-slate-400 mt-4">
                    Shipment berhasil diselesaikan
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500 font-medium">Terlambat</p>
                        <h3 class="text-3xl font-extrabold text-amber-600 mt-2">
                            {{ $delayedShipments }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center text-2xl">
                        ⚠️
                    </div>
                </div>
                <p class="text-xs text-slate-400 mt-4">
                    Melewati estimasi waktu tiba
                </p>
            </div>

        </div>

        {{-- PETA TRACKING --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="p-6 sm:p-8 border-b border-slate-100">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h3 class="text-xl font-bold text-slate-800">
                            Peta Tracking Pengiriman
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Visualisasi lokasi asal, tujuan, dan riwayat perjalanan shipment.
                        </p>
                    </div>

                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-700">
                        Peta Interaktif
                    </span>
                </div>

                <div class="flex flex-wrap gap-4 mt-5 text-xs text-slate-600">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-emerald-600"></span>
                        Lokasi Asal
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-sky-600"></span>
                        Lokasi Tujuan
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-indigo-500"></span>
                        Riwayat Tracking
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                        Tracking Terakhir
                    </div>
                </div>
            </div>

            <div class="relative">
                <div id="customerShipmentMap"
                     class="w-full h-[380px] sm:h-[480px] z-0">
                </div>

                <div id="mapEmptyMessage"
                     class="hidden absolute inset-0 z-[500] bg-white/90 flex items-center justify-center p-6 text-center pointer-events-none">
                    <div>
                        <div class="text-5xl mb-4">📍</div>

                        <h4 class="font-bold text-slate-800">
                            Koordinat Lokasi Belum Tersedia
                        </h4>

                        <p class="text-sm text-slate-500 mt-2 max-w-md">
                            Peta akan menampilkan perjalanan shipment setelah
                            lokasi atau tracking event memiliki koordinat
                            latitude dan longitude.
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-5 bg-slate-50 border-t border-slate-100">
                <p class="text-xs text-slate-500">
                    <strong>Catatan:</strong> Peta menggunakan koordinat lokasi
                    yang tersimpan di database RM Trace. Peta ini belum menerima
                    pembaruan GPS langsung dari kendaraan atau carrier.
                </p>
            </div>

        </div>

        {{-- SHIPMENT TERBARU --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="p-6 sm:p-8 border-b border-slate-100">
                <h3 class="text-xl font-bold text-slate-800">
                    Shipment Terbaru
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    Daftar lima pengiriman terbaru milik kamu.
                </p>
            </div>

            @forelse($recentShipments as $shipment)
                <div class="p-6 border-b border-slate-100 last:border-0 hover:bg-slate-50 transition">
                    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-5">

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-3">
                                <h4 class="font-bold text-slate-800">
                                    {{ $shipment->shipment_name }}
                                </h4>

                                @php
                                    $statusColors = [
                                        'CREATED' => 'bg-slate-100 text-slate-700',
                                        'BOOKED' => 'bg-blue-100 text-blue-700',
                                        'PICKED_UP' => 'bg-indigo-100 text-indigo-700',
                                        'IN_TRANSIT' => 'bg-sky-100 text-sky-700',
                                        'DELIVERED' => 'bg-emerald-100 text-emerald-700',
                                    ];
                                @endphp

                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $statusColors[$shipment->status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ str_replace('_', ' ', $shipment->status) }}
                                </span>
                            </div>

                            <p class="text-sm text-slate-500 mt-2">
                                Tracking:
                                <span class="font-semibold text-slate-700">
                                    {{ $shipment->tracking_number }}
                                </span>
                            </p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-4">
                                <div>
                                    <p class="text-xs text-slate-400">Asal</p>
                                    <p class="text-sm font-semibold text-slate-700">
                                        {{ $shipment->originLocation?->name ?? $shipment->origin ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-400">Tujuan</p>
                                    <p class="text-sm font-semibold text-slate-700">
                                        {{ $shipment->destinationLocation?->name ?? $shipment->destination ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            <p class="text-xs text-slate-500 mt-3">
                                Carrier:
                                {{ $shipment->carrier?->name ?? 'Belum ditentukan' }}
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row xl:flex-col gap-3 xl:items-end">
                            <p class="text-xs text-slate-500">
                                Estimasi tiba:
                                <span class="font-semibold text-slate-700">
                                    {{ $shipment->estimated_delivery
                                        ? \Illuminate\Support\Carbon::parse($shipment->estimated_delivery)->format('d M Y, H:i')
                                        : 'Belum tersedia' }}
                                </span>
                            </p>

                            <a href="{{ route('customer.shipments.show', $shipment->id) }}"
                               class="inline-flex justify-center items-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 transition">
                                Lihat Detail Shipment
                            </a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="p-10 text-center">
                    <div class="text-5xl mb-4">📦</div>
                    <h4 class="font-bold text-slate-800">
                        Belum Ada Shipment
                    </h4>
                    <p class="text-sm text-slate-500 mt-2">
                        Pengiriman yang terdaftar atas akun kamu akan muncul di sini.
                    </p>
                </div>
            @endforelse

        </div>

        {{-- NOTIFIKASI TERBARU --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">
                        Notifikasi Terbaru
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Informasi perkembangan pengiriman kamu.
                    </p>
                </div>

                <a href="{{ route('notifications.index') }}"
                   class="text-sm font-semibold text-sky-600 hover:text-sky-700">
                    Lihat Semua Notifikasi →
                </a>
            </div>

            @forelse($recentNotifications as $notification)
                <div class="p-6 border-b border-slate-100 last:border-0">
                    <div class="flex items-start gap-4">

                        <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0
                            {{ $notification->read_at ? 'bg-slate-100' : 'bg-sky-100' }}">
                            <span class="text-xl">🔔</span>
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="font-bold text-slate-800">
                                    {{ $notification->title }}
                                </h4>

                                @if(!$notification->read_at)
                                    <span class="rounded-full bg-sky-100 px-2.5 py-1 text-xs font-semibold text-sky-700">
                                        Baru
                                    </span>
                                @endif
                            </div>

                            <p class="text-sm text-slate-600 mt-2">
                                {{ $notification->message }}
                            </p>

                            <p class="text-xs text-slate-400 mt-2">
                                {{ $notification->created_at?->format('d M Y, H:i') }}
                            </p>

                            @if($notification->shipment)
                                <a href="{{ route('customer.shipments.show', $notification->shipment->id) }}"
                                   class="inline-flex mt-3 text-sm font-semibold text-emerald-600 hover:text-emerald-700">
                                    Lihat Shipment →
                                </a>
                            @endif
                        </div>

                    </div>
                </div>
            @empty
                <div class="p-8 text-center">
                    <p class="text-slate-500 text-sm">
                        Belum ada notifikasi pengiriman.
                    </p>
                </div>
            @endforelse

        </div>

    </div>

    {{-- LEAFLET MAP --}}
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        crossorigin=""
    />

    <style>
        #customerShipmentMap {
            width: 100%;
            height: 480px;
            background: #e2e8f0;
            cursor: grab;
            z-index: 0;
        }

        #customerShipmentMap:active {
            cursor: grabbing;
        }

        #customerShipmentMap img {
            max-width: none !important;
            max-height: none !important;
        }

        .leaflet-container {
            overflow: hidden;
            background: #e2e8f0;
        }

        .leaflet-popup-content-wrapper {
            border-radius: 12px;
        }

        .leaflet-popup-content {
            margin: 14px;
            line-height: 1.6;
        }

        #mapEmptyMessage {
            pointer-events: none;
        }
    </style>

    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        crossorigin="">
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const mapElement = document.getElementById('customerShipmentMap');
        const emptyMessage = document.getElementById('mapEmptyMessage');

        if (!mapElement || typeof L === 'undefined') {
            console.error('Leaflet atau elemen peta tidak ditemukan.');
            return;
        }

        if (mapElement.dataset.initialized === 'true') {
            return;
        }

        mapElement.dataset.initialized = 'true';

        const shipments = @js($mapShipments->map(function ($shipment) {

            $trackingHistory = $shipment->trackingEvents->map(function ($event) {
                return [
                    'event_name' => $event->event_name,
                    'status' => $event->status,
                    'event_time' => $event->event_time,
                    'location' => [
                        'name' => $event->location?->name,
                        'city' => $event->location?->city,
                        'country' => $event->location?->country,
                        'lat' => $event->location?->latitude,
                        'lng' => $event->location?->longitude,
                    ],
                ];
            })->values();

            return [
                'tracking' => $shipment->tracking_number,
                'name' => $shipment->shipment_name,
                'status' => $shipment->status,

                'origin' => $shipment->originLocation ? [
                    'name' => $shipment->originLocation->name,
                    'city' => $shipment->originLocation->city,
                    'country' => $shipment->originLocation->country,
                    'lat' => $shipment->originLocation->latitude,
                    'lng' => $shipment->originLocation->longitude,
                ] : null,

                'destination' => $shipment->destinationLocation ? [
                    'name' => $shipment->destinationLocation->name,
                    'city' => $shipment->destinationLocation->city,
                    'country' => $shipment->destinationLocation->country,
                    'lat' => $shipment->destinationLocation->latitude,
                    'lng' => $shipment->destinationLocation->longitude,
                ] : null,

                'tracking_history' => $trackingHistory,
            ];
        })->values());

        const map = L.map('customerShipmentMap', {
            dragging: true,
            scrollWheelZoom: true,
            doubleClickZoom: true,
            touchZoom: true,
            boxZoom: true,
            keyboard: true,
            zoomControl: true
        }).setView([20, 10], 2);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const bounds = [];
        let validLocations = 0;

        function getCoordinates(location) {

            if (!location) return null;

            if (
                location.lat === null ||
                location.lng === null ||
                location.lat === '' ||
                location.lng === ''
            ) {
                return null;
            }

            const lat = Number(location.lat);
            const lng = Number(location.lng);

            if (
                !Number.isFinite(lat) ||
                !Number.isFinite(lng) ||
                lat < -90 || lat > 90 ||
                lng < -180 || lng > 180
            ) {
                return null;
            }

            return [lat, lng];
        }

        function escapeHtml(value) {
            return String(value ?? '-').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        function addMarker(location, color, label, tracking, radius = 9) {

            const coordinates = getCoordinates(location);

            if (!coordinates) return null;

            const marker = L.circleMarker(coordinates, {
                radius: radius,
                color: color,
                fillColor: color,
                fillOpacity: 0.9,
                weight: 3
            }).addTo(map);

            marker.bindPopup(`
                <div>
                    <strong>${escapeHtml(label)}</strong><br>
                    ${escapeHtml(location.name)}<br>
                    ${escapeHtml(location.city)},
                    ${escapeHtml(location.country)}<br>
                    <small>Tracking: ${escapeHtml(tracking)}</small>
                </div>
            `);

            bounds.push(coordinates);
            validLocations++;

            return coordinates;
        }

        function addRoutePoint(routePoints, coordinates) {

            if (!coordinates) return;

            const lastPoint = routePoints[routePoints.length - 1];

            if (
                !lastPoint ||
                lastPoint[0] !== coordinates[0] ||
                lastPoint[1] !== coordinates[1]
            ) {
                routePoints.push(coordinates);
            }
        }

        shipments.forEach(function (shipment) {

            const routePoints = [];

            // Lokasi asal.
            const origin = getCoordinates(shipment.origin);

            if (origin) {
                addMarker(
                    shipment.origin,
                    '#059669',
                    'Lokasi Asal',
                    shipment.tracking
                );

                addRoutePoint(routePoints, origin);
            }

            // Riwayat perjalanan.
            const history = shipment.tracking_history || [];

            history.forEach(function (event, index) {

                const location = event.location;
                const coordinates = getCoordinates(location);

                if (!coordinates) return;

                const isLatest = index === history.length - 1;

                addMarker(
                    location,
                    isLatest ? '#f59e0b' : '#6366f1',
                    isLatest
                        ? 'Tracking Terakhir'
                        : event.event_name || 'Riwayat Tracking',
                    shipment.tracking,
                    isLatest ? 10 : 7
                );

                addRoutePoint(routePoints, coordinates);
            });

            // Lokasi tujuan.
            const destination = getCoordinates(shipment.destination);

            if (destination) {
                addMarker(
                    shipment.destination,
                    '#0284c7',
                    'Lokasi Tujuan',
                    shipment.tracking
                );

                addRoutePoint(routePoints, destination);
            }

            // Garis perjalanan.
            if (routePoints.length >= 2) {
                L.polyline(routePoints, {
                    color: '#0ea5e9',
                    weight: 4,
                    opacity: 0.8,
                    dashArray: '8, 8'
                }).addTo(map);
            }
        });

        if (validLocations > 0) {

            if (emptyMessage) {
                emptyMessage.classList.add('hidden');
            }

            map.fitBounds(bounds, {
                padding: [40, 40],
                maxZoom: 7
            });

        } else {

            if (emptyMessage) {
                emptyMessage.classList.remove('hidden');
            }

            map.setView([20, 10], 2);
        }

        setTimeout(function () {
            map.invalidateSize();
        }, 400);

        window.addEventListener('resize', function () {
            map.invalidateSize();
        });

    });
    </script>

</x-app-layout>
