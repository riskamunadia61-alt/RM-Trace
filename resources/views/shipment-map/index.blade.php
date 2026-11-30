
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Shipment Maps
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Monitoring lokasi dan perjalanan seluruh pengiriman RM Trace.
                </p>
            </div>

            <div class="flex items-center gap-2 rounded-xl bg-green-50 px-4 py-2 text-sm font-semibold text-green-700">
                <span class="h-2.5 w-2.5 rounded-full bg-green-500"></span>
                Live Map Monitoring
            </div>
        </div>
    </x-slot>

    <div class="w-full space-y-6 px-4 py-6 sm:px-6 lg:px-8">

        {{-- JUDUL HALAMAN --}}
        <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-green-700 via-green-600 to-sky-600 p-6 text-white shadow-lg sm:p-8">
            <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-center">
                <div>
                    <p class="text-sm font-medium text-green-100">
                        RM Trace Logistics Monitoring
                    </p>

                    <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">
                        Shipment Tracking Map
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm leading-6 text-green-50 sm:text-base">
                        Pantau lokasi asal, perjalanan tracking, dan lokasi tujuan
                        seluruh shipment melalui satu peta terintegrasi.
                        Mendukung perjalanan darat, laut, dan udara.
                    </p>
                </div>

                <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-sm lg:min-w-48">
                    <p class="text-sm text-green-100">Lokasi terpetakan</p>
                    <p class="mt-1 text-4xl font-extrabold">
                        {{ number_format($totalMappedLocations) }}
                    </p>
                    <p class="mt-1 text-xs text-green-100">
                        Lokasi dengan koordinat valid
                    </p>
                </div>
            </div>
        </div>

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Shipments</p>
                        <p class="mt-2 text-3xl font-bold text-slate-800">
                            {{ number_format($totalShipments) }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-sky-100 p-3 text-sky-600">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">In Transit</p>
                        <p class="mt-2 text-3xl font-bold text-sky-600">
                            {{ number_format($inTransitShipments) }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-sky-100 p-3 text-sky-600">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M3 7h11v10H3zM14 10h4l3 3v4h-7M7 20a2 2 0 100-4 2 2 0 000 4zm11 0a2 2 0 100-4 2 2 0 000 4z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Delivered</p>
                        <p class="mt-2 text-3xl font-bold text-green-600">
                            {{ number_format($deliveredShipments) }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-green-100 p-3 text-green-600">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Mapped Locations</p>
                        <p class="mt-2 text-3xl font-bold text-indigo-600">
                            {{ number_format($totalMappedLocations) }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-indigo-100 p-3 text-indigo-600">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 21s7-5.5 7-12a7 7 0 10-14 0c0 6.5 7 12 7 12z"/>
                            <circle cx="12" cy="9" r="2.5"/>
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- FILTER --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-4">
                <h3 class="text-lg font-bold text-slate-800">Filter Shipments</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Cari shipment berdasarkan nomor tracking, nama, asal, atau tujuan.
                </p>
            </div>

            <form method="GET" action="{{ url()->current() }}"
                class="grid grid-cols-1 gap-4 md:grid-cols-3">

                <div class="md:col-span-2">
                    <label for="search" class="mb-2 block text-sm font-semibold text-slate-700">
                        Cari Shipment
                    </label>

                    <input
                        type="text"
                        name="search"
                        id="search"
                        value="{{ request('search') }}"
                        placeholder="Tracking number, nama shipment, asal, tujuan..."
                        class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                    >
                </div>

                <div>
                    <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">
                        Status Shipment
                    </label>

                    <select
                        name="status"
                        id="status"
                        class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500"
                    >
                        <option value="">Semua Status</option>
                        <option value="PENDING" @selected(request('status') === 'PENDING')>Pending</option>
                        <option value="BOOKED" @selected(request('status') === 'BOOKED')>Booked</option>
                        <option value="PICKED_UP" @selected(request('status') === 'PICKED_UP')>Picked Up</option>
                        <option value="IN_TRANSIT" @selected(request('status') === 'IN_TRANSIT')>In Transit</option>
                        <option value="DELIVERED" @selected(request('status') === 'DELIVERED')>Delivered</option>
                        <option value="CANCELLED" @selected(request('status') === 'CANCELLED')>Cancelled</option>
                    </select>
                </div>

                <div class="flex flex-wrap gap-2 md:col-span-3">
                    <button type="submit"
                        class="rounded-xl bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700">
                        Terapkan Filter
                    </button>

                    <a href="{{ url()->current() }}"
                        class="rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- PETA --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-col gap-4 border-b border-slate-200 p-5">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">
                        Interactive Shipment Map
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Klik marker atau garis perjalanan untuk melihat informasi shipment.
                    </p>
                </div>

                {{-- LEGENDA MARKER --}}
                <div class="flex flex-wrap gap-4 text-xs font-medium text-slate-600">
                    <div class="flex items-center gap-2">
                        <span class="h-3 w-3 rounded-full bg-green-600"></span>
                        Lokasi Asal
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="h-3 w-3 rounded-full bg-sky-500"></span>
                        Lokasi Tracking
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="h-3 w-3 rounded-full bg-red-500"></span>
                        Lokasi Tujuan
                    </div>
                </div>

                {{-- LEGENDA MODA TRANSPORTASI --}}
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="mb-3 text-xs font-bold uppercase tracking-wide text-slate-500">
                        Legenda Rute Transportasi
                    </p>

                    <div class="flex flex-wrap gap-x-6 gap-y-3 text-xs font-semibold text-slate-700">
                        <div class="flex items-center gap-2">
                            <span class="h-1 w-8 rounded bg-green-600"></span>
                            ROAD - Darat
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="h-1 w-8 rounded bg-sky-600"></span>
                            SEA - Laut
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="h-1 w-8 rounded bg-violet-600"></span>
                            AIR - Udara
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="w-8 border-t-2 border-dashed border-slate-500"></span>
                            Garis estimasi / fallback
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative">
                <div id="shipmentMap"
                    class="z-0 h-[450px] w-full sm:h-[550px] lg:h-[650px]">
                </div>

                <div id="mapLoading"
                    class="absolute inset-0 z-[500] flex items-center justify-center bg-white/90">
                    <div class="text-center">
                        <div class="mx-auto h-10 w-10 animate-spin rounded-full border-4 border-sky-200 border-t-sky-600"></div>
                        <p class="mt-3 text-sm font-medium text-slate-600">
                            Memuat peta shipment...
                        </p>
                    </div>
                </div>
            </div>

            {{-- INFORMASI PETA --}}
            <div class="grid grid-cols-1 gap-3 border-t border-slate-200 bg-slate-50 p-4 sm:grid-cols-3">
                <div class="rounded-xl bg-white p-3">
                    <p class="text-xs text-slate-500">Total Marker</p>
                    <p class="mt-1 text-xl font-bold text-slate-800">
                        {{ count($mapLocations) }}
                    </p>
                </div>

                <div class="rounded-xl bg-white p-3">
                    <p class="text-xs text-slate-500">Total Segmen Rute</p>
                    <p class="mt-1 text-xl font-bold text-sky-700">
                        {{ count($mapRouteSegments ?? []) + count($mapRoutes ?? []) }}
                    </p>
                </div>

                <div class="rounded-xl bg-white p-3">
                    <p class="text-xs text-slate-500">Sumber Peta</p>
                    <p class="mt-1 text-xl font-bold text-sky-700">
                        OpenStreetMap
                    </p>
                </div>
            </div>
        </div>

        {{-- DAFTAR SHIPMENT --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 p-5">
                <h3 class="text-lg font-bold text-slate-800">Shipment List</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Daftar shipment yang sesuai dengan filter pencarian.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Tracking Number
                            </th>
                            <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Shipment
                            </th>
                            <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Origin
                            </th>
                            <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Destination
                            </th>
                            <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Carrier
                            </th>
                            <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Status
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($shipments as $shipment)
                            @php
                                $statusColor = match($shipment->status) {
                                    'DELIVERED' => 'bg-green-100 text-green-700',
                                    'IN_TRANSIT' => 'bg-sky-100 text-sky-700',
                                    'CANCELLED' => 'bg-red-100 text-red-700',
                                    'PENDING' => 'bg-amber-100 text-amber-700',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                            @endphp

                            <tr class="transition hover:bg-slate-50">
                                <td class="whitespace-nowrap px-5 py-4 text-sm font-bold text-sky-700">
                                    {{ $shipment->tracking_number }}
                                </td>

                                <td class="px-5 py-4 text-sm font-medium text-slate-800">
                                    {{ $shipment->shipment_name ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-sm text-slate-600">
                                    {{ $shipment->origin ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-sm text-slate-600">
                                    {{ $shipment->destination ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-sm text-slate-600">
                                    {{ $shipment->carrier->name ?? 'Not Assigned' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $statusColor }}">
                                        {{ str_replace('_', ' ', $shipment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-500">
                                    Tidak ada shipment yang sesuai dengan pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- KETERANGAN --}}
        <div class="rounded-xl border border-sky-100 bg-sky-50 p-4 text-sm leading-6 text-sky-800">
            <strong>Informasi peta:</strong>
            Garis rute menggunakan data segmen transportasi ROAD, SEA, atau AIR
            yang tersimpan pada sistem. Jika data geometri rute belum tersedia,
            sistem menghubungkan koordinat asal dan tujuan menggunakan garis
            putus-putus. Garis tersebut merupakan visualisasi koordinat,
            bukan bukti jalur perjalanan aktual atau GPS kendaraan, kapal, maupun pesawat.
        </div>

    </div>

    {{-- LEAFLET CSS --}}
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    >

    <style>
        #shipmentMap {
            background: #e2e8f0;
        }

        .shipment-popup {
            min-width: 220px;
            max-width: 320px;
            max-height: 420px;
            overflow-y: auto;
            font-family: Arial, sans-serif;
        }

        .shipment-popup h4 {
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }

        .shipment-popup p {
            margin: 4px 0;
            font-size: 12px;
            color: #475569;
            line-height: 1.5;
        }

        .shipment-popup .popup-status {
            display: inline-block;
            margin-top: 7px;
            border-radius: 999px;
            background: #e0f2fe;
            padding: 4px 9px;
            color: #0369a1;
            font-size: 11px;
            font-weight: 700;
        }

        .custom-map-marker {
            display: flex;
            width: 30px;
            height: 30px;
            align-items: center;
            justify-content: center;
            border: 3px solid white;
            border-radius: 50%;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.35);
            color: white;
            font-size: 12px;
            font-weight: 800;
        }

        .shipment-route-card {
            margin: 8px 0;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 9px;
            background: #f8fafc;
        }

        .shipment-route-card .route-heading {
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .shipment-route-card .route-mode {
            font-weight: 700;
        }

        .shipment-route-card .route-schedule-title {
            margin-top: 7px;
            font-size: 11px;
            font-weight: 700;
            color: #334155;
        }
    </style>

    {{-- LEAFLET JS --}}
    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin="">
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const mapLocations = @json($mapLocations ?? []);
            const mapRoutes = @json($mapRoutes ?? []);
            const mapRouteSegments = @json($mapRouteSegments ?? []);

            const loading = document.getElementById('mapLoading');

            if (typeof L === 'undefined') {
                loading.innerHTML = `
                    <div class="px-5 text-center">
                        <p class="font-bold text-red-600">Peta gagal dimuat.</p>
                        <p class="mt-2 text-sm text-slate-600">
                            Periksa koneksi internet atau pemuatan Leaflet.
                        </p>
                    </div>
                `;
                return;
            }

            // Membuat peta.
            const map = L.map('shipmentMap', {
                zoomControl: true,
                scrollWheelZoom: true
            }).setView([20, 10], 2);

            // OpenStreetMap.
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const bounds = [];

            // Mengamankan teks popup.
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

            // Validasi koordinat.
            function isValidCoordinate(lat, lng) {
                return Number.isFinite(lat)
                    && Number.isFinite(lng)
                    && lat >= -90
                    && lat <= 90
                    && lng >= -180
                    && lng <= 180;
            }

            // Warna marker berdasarkan tipe titik.
            function getMarkerColor(type) {
                if (type === 'origin') return '#16a34a';
                if (type === 'destination') return '#ef4444';
                return '#0284c7';
            }

            // Warna berdasarkan moda transportasi.
            const modeColors = {
                ROAD: '#16a34a',
                SEA: '#0284c7',
                AIR: '#9333ea'
            };

            function getModeColor(mode) {
                return modeColors[String(mode || '').toUpperCase()] || '#64748b';
            }

            // Format jadwal untuk popup.
            function scheduleValue(value, fallback) {
                return value
                    ? escapeHtml(value)
                    : fallback;
            }

            /*
             * MARKER LOKASI
             */

            mapLocations.forEach(function (location) {

                const lat = Number(location.latitude);
                const lng = Number(location.longitude);

                if (!isValidCoordinate(lat, lng)) {
                    return;
                }

                const markerTypes = location.marker_types || [];

                let markerType = 'tracking';

                if (markerTypes.includes('origin')) {
                    markerType = 'origin';
                } else if (markerTypes.includes('destination')) {
                    markerType = 'destination';
                }

                const color = getMarkerColor(markerType);

                const marker = L.marker([lat, lng], {
                    icon: L.divIcon({
                        className: '',
                        html: `
                            <div class="custom-map-marker"
                                style="background:${color}">
                                ●
                            </div>
                        `,
                        iconSize: [30, 30],
                        iconAnchor: [15, 15]
                    })
                }).addTo(map);

                /*
                 * SHIPMENT TERKAIT + JADWAL RUTE
                 *
                 * Menampilkan jadwal segmen yang memiliki
                 * lokasi ini sebagai titik asal atau tujuan.
                 */

                let shipmentHtml = '';

                (location.shipments || []).forEach(function (shipment) {

                    let relatedRoutesHtml = '';

                    const relatedRoutes = shipment.related_routes || [];

                    if (relatedRoutes.length > 0) {

                        relatedRoutes.forEach(function (route) {

                            const mode = String(
                                route.transport_mode || ''
                            ).toUpperCase();

                            const routeColor = getModeColor(mode);

                            const originName = [
                                route.origin_name,
                                route.origin_city,
                                route.origin_country
                            ].filter(Boolean).join(', ');

                            const destinationName = [
                                route.destination_name,
                                route.destination_city,
                                route.destination_country
                            ].filter(Boolean).join(', ');

                            const distance = route.distance_km !== null
                                && route.distance_km !== undefined
                                ? `${escapeHtml(route.distance_km)} km`
                                : 'Belum tersedia';

                            const duration = route.estimated_duration_minutes !== null
                                && route.estimated_duration_minutes !== undefined
                                ? `${escapeHtml(route.estimated_duration_minutes)} menit`
                                : 'Belum tersedia';

                            relatedRoutesHtml += `
                                <div class="shipment-route-card">

                                    <div class="route-heading">
                                        Segmen ${escapeHtml(route.sequence)}
                                        -
                                        <span class="route-mode"
                                            style="color:${routeColor}">
                                            ${escapeHtml(mode)}
                                        </span>
                                    </div>

                                    <p>
                                        <strong>Asal:</strong><br>
                                        ${escapeHtml(originName)}
                                    </p>

                                    <p>
                                        <strong>Tujuan:</strong><br>
                                        ${escapeHtml(destinationName)}
                                    </p>

                                    <p>
                                        <strong>Status segmen:</strong>
                                        ${escapeHtml(route.status)}
                                    </p>

                                    <p>
                                        <strong>Jarak:</strong>
                                        ${distance}
                                    </p>

                                    <p>
                                        <strong>Estimasi durasi:</strong>
                                        ${duration}
                                    </p>

                                    <hr style="margin:7px 0;border-color:#cbd5e1">

                                    <p class="route-schedule-title">
                                        JADWAL KEBERANGKATAN
                                    </p>

                                    <p>
                                        Estimasi:<br>
                                        <strong>
                                            ${scheduleValue(
                                                route.estimated_departure,
                                                'Belum dijadwalkan'
                                            )}
                                        </strong>
                                    </p>

                                    <p>
                                        Aktual:<br>
                                        <strong>
                                            ${scheduleValue(
                                                route.actual_departure,
                                                'Belum tercatat'
                                            )}
                                        </strong>
                                    </p>

                                    <hr style="margin:7px 0;border-color:#cbd5e1">

                                    <p class="route-schedule-title">
                                        JADWAL KEDATANGAN
                                    </p>

                                    <p>
                                        Estimasi:<br>
                                        <strong>
                                            ${scheduleValue(
                                                route.estimated_arrival,
                                                'Belum dijadwalkan'
                                            )}
                                        </strong>
                                    </p>

                                    <p>
                                        Aktual:<br>
                                        <strong>
                                            ${scheduleValue(
                                                route.actual_arrival,
                                                'Belum tercatat'
                                            )}
                                        </strong>
                                    </p>

                                </div>
                            `;
                        });

                    } else {

                        relatedRoutesHtml = `
                            <p class="mt-2 text-xs text-slate-500">
                                Belum ada segmen rute terjadwal
                                yang terhubung dengan lokasi ini.
                            </p>
                        `;
                    }

                    shipmentHtml += `
                        <div style="margin:8px 0">

                            <p>
                                <strong>
                                    ${escapeHtml(shipment.tracking_number)}
                                </strong><br>

                                ${escapeHtml(shipment.shipment_name)}<br>

                                Status shipment:
                                ${escapeHtml(shipment.status)}<br>

                                Carrier:
                                ${escapeHtml(shipment.carrier)}
                            </p>

                            <div style="margin-top:8px">
                                <strong style="font-size:12px;color:#0f172a">
                                    Informasi Rute dan Jadwal
                                </strong>

                                ${relatedRoutesHtml}
                            </div>

                        </div>

                        <hr style="margin:9px 0;border-color:#e2e8f0">
                    `;
                });

                /*
                 * POPUP MARKER
                 */

                const popupHtml = `
                    <div class="shipment-popup">

                        <h4>${escapeHtml(location.name)}</h4>

                        <p>
                            ${escapeHtml(location.city)},
                            ${escapeHtml(location.country)}
                        </p>

                        <p>
                            Tipe lokasi:
                            ${escapeHtml(location.location_type)}
                        </p>

                        <p>
                            Total shipment:
                            <strong>${escapeHtml(location.shipment_count)}</strong>
                        </p>

                        ${location.latest_event ? `
                            <p>
                                Event terakhir:
                                ${escapeHtml(location.latest_event)}
                            </p>

                            <p>
                                Waktu:
                                ${escapeHtml(location.latest_event_time)}
                            </p>
                        ` : ''}

                        <hr style="margin:8px 0;border-color:#e2e8f0">

                        <strong style="font-size:12px">
                            Shipment Terkait
                        </strong>

                        ${shipmentHtml || '<p>Belum ada informasi shipment.</p>'}

                    </div>
                `;

                marker.bindPopup(popupHtml);

                bounds.push([lat, lng]);
            });

            /*
             * MULTIMODAL ROUTE SEGMENTS
             */

            const shipmentsWithSegments = new Set();

            mapRouteSegments.forEach(function (segment) {

                shipmentsWithSegments.add(String(segment.shipment_id));

                let points = [];

                // Gunakan route_geometry jika tersedia.
                if (
                    Array.isArray(segment.geometry) &&
                    segment.geometry.length >= 2
                ) {
                    points = segment.geometry
                        .map(function (point) {
                            return [
                                Number(point.latitude),
                                Number(point.longitude)
                            ];
                        })
                        .filter(function (point) {
                            return isValidCoordinate(point[0], point[1]);
                        });
                }

                // Fallback koordinat asal dan tujuan.
                if (
                    points.length < 2 &&
                    Array.isArray(segment.fallback_coordinates)
                ) {
                    points = segment.fallback_coordinates
                        .map(function (point) {
                            return [
                                Number(point.latitude),
                                Number(point.longitude)
                            ];
                        })
                        .filter(function (point) {
                            return isValidCoordinate(point[0], point[1]);
                        });
                }

                if (points.length < 2) {
                    return;
                }

                const mode = String(segment.transport_mode || '').toUpperCase();
                const color = getModeColor(mode);

                const routeSource = segment.route_source || 'STRAIGHT_LINE_FALLBACK';
                const isFallback = routeSource !== 'STORED_GEOMETRY';

                const polyline = L.polyline(points, {
                    color: color,
                    weight: 5,
                    opacity: 0.9,
                    lineCap: 'round',
                    lineJoin: 'round',
                    dashArray: isFallback ? '10, 9' : null
                }).addTo(map);

                const originName = segment.origin
                    ? `${segment.origin.name}, ${segment.origin.city}, ${segment.origin.country}`
                    : '-';

                const destinationName = segment.destination
                    ? `${segment.destination.name}, ${segment.destination.city}, ${segment.destination.country}`
                    : '-';

                const distance = segment.distance_km !== null
                    && segment.distance_km !== undefined
                    ? `${escapeHtml(segment.distance_km)} km`
                    : 'Belum tersedia';

                const duration = segment.estimated_duration_minutes !== null
                    && segment.estimated_duration_minutes !== undefined
                    ? `${escapeHtml(segment.estimated_duration_minutes)} menit`
                    : 'Belum tersedia';

                const routeSourceLabel = isFallback
                    ? 'Garis penghubung koordinat (fallback)'
                    : 'Geometri rute tersimpan';

                /*
                 * POPUP DETAIL SEGMEN RUTE
                 */

                const popupHtml = `
                    <div class="shipment-popup">
                        <h4>Shipment Route Segment</h4>

                        <p>
                            Tracking:
                            <strong>${escapeHtml(segment.tracking_number)}</strong>
                        </p>

                        <p>
                            Nama shipment:
                            ${escapeHtml(segment.shipment_name)}
                        </p>

                        <p>
                            Segmen:
                            <strong>${escapeHtml(segment.sequence)}</strong>
                        </p>

                        <p>
                            Moda transportasi:
                            <strong style="color:${color}">
                                ${escapeHtml(mode)}
                            </strong>
                        </p>

                        <p>
                            Status segmen:
                            ${escapeHtml(segment.status)}
                        </p>

                        <p>
                            Status shipment:
                            ${escapeHtml(segment.shipment_status)}
                        </p>

                        <p>
                            Carrier:
                            ${escapeHtml(segment.carrier)}
                        </p>

                        <hr style="margin:8px 0;border-color:#e2e8f0">

                        <p>
                            <strong>Asal:</strong><br>
                            ${escapeHtml(originName)}
                        </p>

                        <p>
                            <strong>Tujuan:</strong><br>
                            ${escapeHtml(destinationName)}
                        </p>

                        <hr style="margin:8px 0;border-color:#e2e8f0">

                        <p><strong>Informasi Perjalanan</strong></p>
                        <p>Jarak: ${distance}</p>
                        <p>Estimasi durasi: ${duration}</p>
                        <p>Jumlah titik koordinat: ${points.length}</p>

                        <hr style="margin:8px 0;border-color:#e2e8f0">

                        <p><strong>Jadwal Keberangkatan</strong></p>

                        <p>
                            Estimasi keberangkatan:<br>
                            <strong>${escapeHtml(segment.estimated_departure || 'Belum dijadwalkan')}</strong>
                        </p>

                        <p>
                            Keberangkatan aktual:<br>
                            <strong>${escapeHtml(segment.actual_departure || 'Belum tercatat')}</strong>
                        </p>

                        <hr style="margin:8px 0;border-color:#e2e8f0">

                        <p><strong>Jadwal Kedatangan</strong></p>

                        <p>
                            Estimasi kedatangan:<br>
                            <strong>${escapeHtml(segment.estimated_arrival || 'Belum dijadwalkan')}</strong>
                        </p>

                        <p>
                            Kedatangan aktual:<br>
                            <strong>${escapeHtml(segment.actual_arrival || 'Belum tercatat')}</strong>
                        </p>

                        <hr style="margin:8px 0;border-color:#e2e8f0">

                        <p>
                            Sumber garis:<br>
                            ${escapeHtml(routeSourceLabel)}
                        </p>

                        <span class="popup-status">
                            ${escapeHtml(mode)} TRANSPORT
                        </span>
                    </div>
                `;

                polyline.bindPopup(popupHtml);

                points.forEach(function (point) {
                    bounds.push(point);
                });
            });

            /*
             * LEGACY ROUTES
             *
             * Digunakan untuk shipment yang belum memiliki
             * shipment_routes agar tidak terjadi duplikasi.
             */

            mapRoutes.forEach(function (route) {

                if (shipmentsWithSegments.has(String(route.shipment_id))) {
                    return;
                }

                const points = (route.points || [])
                    .map(function (point) {
                        return [
                            Number(point.latitude),
                            Number(point.longitude)
                        ];
                    })
                    .filter(function (point) {
                        return isValidCoordinate(point[0], point[1]);
                    });

                if (points.length < 2) {
                    return;
                }

                const color = route.status === 'DELIVERED'
                    ? '#16a34a'
                    : route.status === 'CANCELLED'
                        ? '#ef4444'
                        : '#64748b';

                const polyline = L.polyline(points, {
                    color: color,
                    weight: 4,
                    opacity: 0.75,
                    dashArray: '8, 8',
                    lineCap: 'round',
                    lineJoin: 'round'
                }).addTo(map);

                polyline.bindPopup(`
                    <div class="shipment-popup">
                        <h4>Shipment Tracking Route</h4>

                        <p>
                            Tracking:
                            <strong>${escapeHtml(route.tracking_number)}</strong>
                        </p>

                        <p>Nama: ${escapeHtml(route.shipment_name)}</p>
                        <p>Status: ${escapeHtml(route.status)}</p>
                        <p>Carrier: ${escapeHtml(route.carrier)}</p>
                        <p>Asal: ${escapeHtml(route.origin)}</p>
                        <p>Tujuan: ${escapeHtml(route.destination)}</p>
                        <p>Jumlah titik: ${points.length}</p>

                        <p>
                            Sumber:
                            Tracking Events
                        </p>
                    </div>
                `);

                points.forEach(function (point) {
                    bounds.push(point);
                });
            });

            // Atur tampilan berdasarkan lokasi yang tersedia.
            if (bounds.length > 0) {
                map.fitBounds(bounds, {
                    padding: [45, 45],
                    maxZoom: 8
                });
            }

            // Hilangkan loading.
            loading.style.display = 'none';

            // Memastikan ukuran peta benar.
            setTimeout(function () {
                map.invalidateSize();
            }, 300);

        });
    </script>

</x-app-layout>
