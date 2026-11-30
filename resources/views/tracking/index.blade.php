
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Tracking Management</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Monitor aktivitas dan perjalanan seluruh pengiriman.
                </p>
            </div>

            <a href="{{ route('shipments.index') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-green-600 text-white text-sm font-semibold hover:bg-green-700 transition shadow-md">
                📦 View Shipments
            </a>
        </div>
    </x-slot>

    @php
        $statusColors = [
            'CREATED' => 'bg-slate-100 text-slate-700',
            'BOOKED' => 'bg-blue-100 text-blue-700',
            'PICKED_UP' => 'bg-indigo-100 text-indigo-700',
            'IN_TRANSIT' => 'bg-sky-100 text-sky-700',
            'DELIVERED' => 'bg-green-100 text-green-700',
            'CANCELLED' => 'bg-red-100 text-red-700',
            'CUSTOMS_HOLD' => 'bg-amber-100 text-amber-700',
        ];

        $statusLabels = [
            'CREATED' => 'Created',
            'BOOKED' => 'Booked',
            'PICKED_UP' => 'Picked Up',
            'IN_TRANSIT' => 'In Transit',
            'DELIVERED' => 'Delivered',
            'CANCELLED' => 'Cancelled',
            'CUSTOMS_HOLD' => 'Customs Hold',
        ];

        $routeStatusColors = [
            'PENDING' => 'bg-amber-100 text-amber-700',
            'IN_TRANSIT' => 'bg-sky-100 text-sky-700',
            'COMPLETED' => 'bg-green-100 text-green-700',
            'CANCELLED' => 'bg-red-100 text-red-700',
        ];

        $transportLabels = [
            'ROAD' => 'Road Transport',
            'SEA' => 'Sea Freight',
            'AIR' => 'Air Freight',
        ];

        $transportIcons = [
            'ROAD' => '🚚',
            'SEA' => '🚢',
            'AIR' => '✈️',
        ];
    @endphp

    <div class="w-full px-4 sm:px-6 lg:px-8 py-6 space-y-8">

        <!-- HERO -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-green-600 via-teal-600 to-sky-500 p-8 sm:p-10 shadow-lg">
            <div class="absolute -right-10 -top-20 w-64 h-64 rounded-full bg-white/10"></div>
            <div class="absolute right-32 -bottom-28 w-72 h-72 rounded-full bg-white/10"></div>

            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-xs font-semibold text-white mb-5">
                    <span class="w-2 h-2 rounded-full bg-green-300 animate-pulse"></span>
                    SHIPMENT TRACKING CENTER
                </div>

                <h1 class="text-3xl sm:text-4xl font-bold text-white mb-3">
                    Shipment Tracking Center
                </h1>

                <p class="text-white/90 text-sm sm:text-base leading-relaxed max-w-3xl">
                    Pantau perubahan status, lokasi operasional, jadwal,
                    dan tahapan perjalanan seluruh pengiriman dalam satu halaman.
                </p>
            </div>
        </div>

        <!-- TRACKING STATISTICS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500 font-medium">Total Tracking Events</p>
                        <h3 class="text-3xl font-bold text-slate-800 mt-3">
                            {{ number_format($totalEvents) }}
                        </h3>
                        <p class="text-xs text-slate-400 mt-2">Seluruh aktivitas tercatat</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-sky-100 flex items-center justify-center text-2xl">📊</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500 font-medium">Created Events</p>
                        <h3 class="text-3xl font-bold text-slate-800 mt-3">
                            {{ number_format($createdEvents) }}
                        </h3>
                        <p class="text-xs text-slate-400 mt-2">Pengiriman baru tercatat</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center text-2xl">📝</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500 font-medium">In Transit Events</p>
                        <h3 class="text-3xl font-bold text-sky-600 mt-3">
                            {{ number_format($inTransitEvents) }}
                        </h3>
                        <p class="text-xs text-slate-400 mt-2">Aktivitas perjalanan</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-sky-100 flex items-center justify-center text-2xl">🚚</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500 font-medium">Delivered Events</p>
                        <h3 class="text-3xl font-bold text-green-600 mt-3">
                            {{ number_format($deliveredEvents) }}
                        </h3>
                        <p class="text-xs text-slate-400 mt-2">Aktivitas pengiriman selesai</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center text-2xl">✅</div>
                </div>
            </div>

        </div>

        <!-- TRACKING STATUS OVERVIEW -->
        <div>
            <div class="mb-4">
                <h3 class="text-lg font-bold text-slate-800">Tracking Status Overview</h3>
                <p class="text-sm text-slate-500">
                    Ringkasan aktivitas berdasarkan status pengiriman.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                @foreach([
                    ['label' => 'Booked', 'value' => $bookedEvents, 'color' => 'text-blue-600', 'icon' => '📋'],
                    ['label' => 'Picked Up', 'value' => $pickedUpEvents, 'color' => 'text-indigo-600', 'icon' => '📦'],
                    ['label' => 'In Transit', 'value' => $inTransitEvents, 'color' => 'text-sky-600', 'icon' => '🚛'],
                    ['label' => 'Delivered', 'value' => $deliveredEvents, 'color' => 'text-green-600', 'icon' => '🏁'],
                ] as $item)
                    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-500">{{ $item['label'] }}</p>
                                <h3 class="text-2xl font-bold {{ $item['color'] }} mt-2">
                                    {{ number_format($item['value']) }}
                                </h3>
                            </div>
                            <span class="text-2xl">{{ $item['icon'] }}</span>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>

        <!-- ===================================== -->
        <!-- ROUTE & JOURNEY -->
        <!-- ===================================== -->

        <section id="route-journey" class="space-y-5">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-2xl">🗺️</span>
                        <h3 class="text-xl font-bold text-slate-800">Route & Journey Management</h3>
                    </div>
                    <p class="text-sm text-slate-500 mt-1">
                        Pantau tahapan perjalanan dan perbarui jadwal setiap segmen pengiriman.
                    </p>
                </div>

                <span class="inline-flex items-center px-4 py-2 rounded-full bg-sky-50 text-sky-700 text-xs font-semibold">
                    {{ $routeShipments->total() }} Shipments with Routes
                </span>
            </div>

            <!-- ROUTE STATISTICS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">

                <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
                    <p class="text-xs text-slate-500 font-medium">Shipments with Routes</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-2">
                        {{ number_format($totalRouteShipments) }}
                    </h3>
                    <span class="text-2xl">📦</span>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
                    <p class="text-xs text-slate-500 font-medium">Total Route Segments</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-2">
                        {{ number_format($totalRouteSegments) }}
                    </h3>
                    <span class="text-2xl">🛣️</span>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
                    <p class="text-xs text-slate-500 font-medium">Pending Segments</p>
                    <h3 class="text-2xl font-bold text-amber-600 mt-2">
                        {{ number_format($pendingRouteSegments) }}
                    </h3>
                    <span class="text-2xl">⏳</span>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
                    <p class="text-xs text-slate-500 font-medium">In Transit Segments</p>
                    <h3 class="text-2xl font-bold text-sky-600 mt-2">
                        {{ number_format($inTransitRouteSegments) }}
                    </h3>
                    <span class="text-2xl">🚚</span>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
                    <p class="text-xs text-slate-500 font-medium">Completed Segments</p>
                    <h3 class="text-2xl font-bold text-green-600 mt-2">
                        {{ number_format($completedRouteSegments) }}
                    </h3>
                    <span class="text-2xl">✅</span>
                </div>

            </div>

            <!-- ROUTE SHIPMENT LIST -->
            <div class="space-y-5">

                @forelse($routeShipments as $shipment)

                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">

                        <!-- SHIPMENT HEADER -->
                        <div class="p-5 sm:p-6 bg-gradient-to-r from-green-50 to-sky-50 border-b border-slate-100">
                            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">

                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs font-semibold text-green-700 bg-green-100 px-3 py-1 rounded-full">
                                            {{ $shipment->tracking_number }}
                                        </span>

                                        <span class="text-xs text-slate-500">
                                            {{ $shipment->shipmentRoutes->count() }} route segments
                                        </span>
                                    </div>

                                    <h4 class="text-lg font-bold text-slate-800 mt-2">
                                        {{ $shipment->shipment_name }}
                                    </h4>

                                    <div class="flex flex-wrap gap-x-5 gap-y-1 text-xs text-slate-500 mt-2">
                                        <span>
                                            Customer:
                                            <strong class="text-slate-700">
                                                {{ $shipment->customer?->name ?? 'N/A' }}
                                            </strong>
                                        </span>

                                        <span>
                                            Carrier:
                                            <strong class="text-slate-700">
                                                {{ $shipment->carrier?->name ?? 'N/A' }}
                                            </strong>
                                        </span>
                                    </div>
                                </div>

                                <a href="{{ route('shipments.show', $shipment->id) }}"
                                   class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-100 transition">
                                    View Shipment Detail →
                                </a>

                            </div>
                        </div>

                        <!-- ROUTE SEGMENTS -->
                        <div class="p-5 sm:p-6 space-y-5">

                            @foreach($shipment->shipmentRoutes as $route)

                                @php
                                    $routeStatus = strtoupper($route->status ?? 'PENDING');

                                    $routeBadge = $routeStatusColors[$routeStatus]
                                        ?? 'bg-slate-100 text-slate-700';

                                    $originName = $route->originLocation?->name ?? 'Origin unavailable';

                                    if ($route->is_recipient_destination) {
                                        $destinationName = 'Recipient Address';
                                        $destinationCity = $shipment->recipient_city;
                                        $destinationCountry = $shipment->recipient_country;
                                        $destinationAddress = $shipment->recipient_address;
                                    } else {
                                        $destinationName = $route->destinationLocation?->name ?? 'Destination unavailable';
                                        $destinationCity = $route->destinationLocation?->city;
                                        $destinationCountry = $route->destinationLocation?->country;
                                        $destinationAddress = $route->destinationLocation?->address;
                                    }

                                    $originLocationText = collect([
                                        $route->originLocation?->city,
                                        $route->originLocation?->country,
                                    ])->filter()->implode(', ');

                                    $destinationLocationText = collect([
                                        $destinationCity,
                                        $destinationCountry,
                                    ])->filter()->implode(', ');
                                @endphp

                                <div class="border border-slate-200 rounded-2xl overflow-hidden">

                                    <!-- SEGMENT TITLE -->
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-4 py-4 bg-slate-50 border-b border-slate-100">

                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-sky-100 flex items-center justify-center text-xl">
                                                {{ $transportIcons[$route->transport_mode] ?? '🚛' }}
                                            </div>

                                            <div>
                                                <p class="text-sm font-bold text-slate-800">
                                                    Segment {{ $route->sequence }}
                                                    · {{ $transportLabels[$route->transport_mode] ?? $route->transport_mode }}
                                                </p>

                                                <p class="text-xs text-slate-500 mt-1">
                                                    {{ $route->transport_mode }}
                                                </p>
                                            </div>
                                        </div>

                                        <span class="inline-flex w-fit px-3 py-1.5 rounded-full text-xs font-semibold {{ $routeBadge }}">
                                            {{ str_replace('_', ' ', $routeStatus) }}
                                        </span>

                                    </div>

                                    <!-- ROUTE DETAILS -->
                                    <div class="p-4 grid grid-cols-1 lg:grid-cols-3 gap-5">

                                        <!-- ORIGIN -->
                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400 mb-2">
                                                Origin
                                            </p>

                                            <p class="text-sm font-bold text-slate-800">
                                                📍 {{ $originName }}
                                            </p>

                                            <p class="text-xs text-slate-500 mt-1">
                                                {{ $originLocationText ?: 'Location details unavailable' }}
                                            </p>
                                        </div>

                                        <!-- DESTINATION -->
                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400 mb-2">
                                                Destination
                                            </p>

                                            <p class="text-sm font-bold text-slate-800">
                                                🏁 {{ $destinationName }}
                                            </p>

                                            @if($destinationLocationText)
                                                <p class="text-xs text-slate-500 mt-1">
                                                    {{ $destinationLocationText }}
                                                </p>
                                            @endif

                                            @if($destinationAddress)
                                                <p class="text-xs text-slate-500 mt-1">
                                                    {{ $destinationAddress }}
                                                </p>
                                            @endif

                                            @if($route->is_recipient_destination)
                                                <span class="inline-flex mt-2 px-2 py-1 rounded-lg bg-green-50 text-green-700 text-xs font-semibold">
                                                    Final Recipient Destination
                                                </span>
                                            @endif
                                        </div>

                                        <!-- SCHEDULE -->
                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400 mb-2">
                                                Journey Schedule
                                            </p>

                                            <div class="space-y-2 text-xs">
                                                <p class="text-slate-600">
                                                    Estimated Departure:
                                                    <strong class="text-slate-800">
                                                        {{ $route->estimated_departure?->format('d M Y, H:i') ?? 'Not set' }}
                                                    </strong>
                                                </p>

                                                <p class="text-slate-600">
                                                    Actual Departure:
                                                    <strong class="text-slate-800">
                                                        {{ $route->actual_departure?->format('d M Y, H:i') ?? 'Not recorded' }}
                                                    </strong>
                                                </p>

                                                <p class="text-slate-600">
                                                    Estimated Arrival:
                                                    <strong class="text-slate-800">
                                                        {{ $route->estimated_arrival?->format('d M Y, H:i') ?? 'Not set' }}
                                                    </strong>
                                                </p>

                                                <p class="text-slate-600">
                                                    Actual Arrival:
                                                    <strong class="text-slate-800">
                                                        {{ $route->actual_arrival?->format('d M Y, H:i') ?? 'Not recorded' }}
                                                    </strong>
                                                </p>
                                            </div>
                                        </div>

                                    </div>

                                    <!-- UPDATE JOURNEY -->
                                    <div class="border-t border-slate-100 p-4 bg-slate-50/70">

                                        <details>
                                            <summary class="cursor-pointer list-none flex flex-wrap items-center justify-between gap-3">
                                                <span class="text-sm font-semibold text-slate-700">
                                                    ⚙️ Update Journey Schedule & Status
                                                </span>

                                                <span class="text-xs font-semibold text-sky-700">
                                                    Edit Segment ↓
                                                </span>
                                            </summary>

                                            <form action="{{ route('shipments.routes.schedule.update', [$shipment->id, $route->id]) }}"
                                                  method="POST"
                                                  class="mt-5 space-y-4">

                                                @csrf
                                                @method('PUT')

                                                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">

                                                    <!-- STATUS -->
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                                                            Segment Status
                                                        </label>

                                                        <select name="status"
                                                                required
                                                                class="w-full rounded-xl border-slate-200 text-sm focus:border-green-500 focus:ring-green-500">
                                                            <option value="PENDING" @selected($routeStatus === 'PENDING')>Pending</option>
                                                            <option value="IN_TRANSIT" @selected($routeStatus === 'IN_TRANSIT')>In Transit</option>
                                                            <option value="COMPLETED" @selected($routeStatus === 'COMPLETED')>Completed</option>
                                                            <option value="CANCELLED" @selected($routeStatus === 'CANCELLED')>Cancelled</option>
                                                        </select>
                                                    </div>

                                                    <!-- ESTIMATED DEPARTURE -->
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                                                            Estimated Departure
                                                        </label>

                                                        <input type="datetime-local"
                                                               name="estimated_departure"
                                                               value="{{ $route->estimated_departure?->format('Y-m-d\TH:i') }}"
                                                               class="w-full rounded-xl border-slate-200 text-sm focus:border-green-500 focus:ring-green-500">
                                                    </div>

                                                    <!-- ACTUAL DEPARTURE -->
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                                                            Actual Departure
                                                        </label>

                                                        <input type="datetime-local"
                                                               name="actual_departure"
                                                               value="{{ $route->actual_departure?->format('Y-m-d\TH:i') }}"
                                                               class="w-full rounded-xl border-slate-200 text-sm focus:border-green-500 focus:ring-green-500">
                                                    </div>

                                                    <!-- ESTIMATED ARRIVAL -->
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                                                            Estimated Arrival
                                                        </label>

                                                        <input type="datetime-local"
                                                               name="estimated_arrival"
                                                               value="{{ $route->estimated_arrival?->format('Y-m-d\TH:i') }}"
                                                               class="w-full rounded-xl border-slate-200 text-sm focus:border-green-500 focus:ring-green-500">
                                                    </div>

                                                    <!-- ACTUAL ARRIVAL -->
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                                                            Actual Arrival
                                                        </label>

                                                        <input type="datetime-local"
                                                               name="actual_arrival"
                                                               value="{{ $route->actual_arrival?->format('Y-m-d\TH:i') }}"
                                                               class="w-full rounded-xl border-slate-200 text-sm focus:border-green-500 focus:ring-green-500">
                                                    </div>

                                                </div>

                                                <div class="flex flex-wrap items-center justify-between gap-3">
                                                    <p class="text-xs text-slate-500">
                                                        Pastikan waktu kedatangan tidak lebih awal daripada waktu keberangkatan.
                                                    </p>

                                                    <button type="submit"
                                                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-green-600 text-white text-sm font-semibold hover:bg-green-700 transition">
                                                        💾 Save Journey Update
                                                    </button>
                                                </div>

                                            </form>
                                        </details>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                @empty

                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-12 text-center">
                        <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-3xl mx-auto mb-4">
                            🗺️
                        </div>

                        <h4 class="text-lg font-bold text-slate-700">
                            No Route Data Found
                        </h4>

                        <p class="text-sm text-slate-500 mt-2 max-w-lg mx-auto">
                            Belum ada shipment yang memiliki segmen perjalanan.
                            Tambahkan rute melalui proses pembuatan shipment terlebih dahulu.
                        </p>

                        <a href="{{ route('shipments.index') }}"
                           class="inline-flex mt-5 px-5 py-2.5 rounded-xl bg-green-600 text-white text-sm font-semibold hover:bg-green-700 transition">
                            View Shipments
                        </a>
                    </div>

                @endforelse

            </div>

            <!-- ROUTE PAGINATION -->
            @if($routeShipments->hasPages())
                <div class="bg-white rounded-2xl border border-slate-100 p-5">
                    {{ $routeShipments->links() }}
                </div>
            @endif

        </section>

        <!-- ===================================== -->
        <!-- TRACKING ACTIVITY HISTORY -->
        <!-- ===================================== -->

        <section id="tracking-activity" class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">

            <div class="p-6 border-b border-slate-100">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            Tracking Activity History
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Riwayat perubahan status seluruh pengiriman.
                        </p>
                    </div>

                    <span class="text-xs font-semibold px-3 py-2 rounded-full bg-green-50 text-green-700">
                        {{ $trackingEvents->total() }} Records Found
                    </span>
                </div>
            </div>

            <!-- SEARCH AND FILTER -->
            <div class="p-6 bg-slate-50 border-b border-slate-100">

                <form action="{{ route('tracking.index') }}"
                      method="GET"
                      class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <div class="md:col-span-2">
                        <label for="search" class="block text-sm font-semibold text-slate-700 mb-2">
                            Search Shipment
                        </label>

                        <input type="text"
                               id="search"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari tracking number atau nama pengiriman..."
                               class="w-full rounded-xl border-slate-200 focus:border-green-500 focus:ring-green-500 text-sm">
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-semibold text-slate-700 mb-2">
                            Filter Status
                        </label>

                        <select id="status"
                                name="status"
                                class="w-full rounded-xl border-slate-200 focus:border-green-500 focus:ring-green-500 text-sm">
                            <option value="">All Status</option>
                            <option value="CREATED" @selected(request('status') === 'CREATED')>Created</option>
                            <option value="BOOKED" @selected(request('status') === 'BOOKED')>Booked</option>
                            <option value="PICKED_UP" @selected(request('status') === 'PICKED_UP')>Picked Up</option>
                            <option value="IN_TRANSIT" @selected(request('status') === 'IN_TRANSIT')>In Transit</option>
                            <option value="DELIVERED" @selected(request('status') === 'DELIVERED')>Delivered</option>
                            <option value="CANCELLED" @selected(request('status') === 'CANCELLED')>Cancelled</option>
                            <option value="CUSTOMS_HOLD" @selected(request('status') === 'CUSTOMS_HOLD')>Customs Hold</option>
                        </select>
                    </div>

                    <div class="md:col-span-3 flex flex-wrap gap-3">
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-green-600 text-white rounded-xl text-sm font-semibold hover:bg-green-700 transition">
                            🔍 Search
                        </button>

                        <a href="{{ route('tracking.index') }}"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl text-sm font-semibold hover:bg-slate-100 transition">
                            ↻ Reset Filter
                        </a>
                    </div>

                </form>

            </div>

            <!-- TRACKING TABLE -->
            <div class="overflow-x-auto">

                <table class="w-full min-w-[1000px] text-left">

                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Shipment</th>
                            <th class="px-6 py-4 font-semibold">Customer</th>
                            <th class="px-6 py-4 font-semibold">Activity</th>
                            <th class="px-6 py-4 font-semibold">Location</th>
                            <th class="px-6 py-4 font-semibold">Date & Time</th>
                            <th class="px-6 py-4 font-semibold">Source</th>
                            <th class="px-6 py-4 font-semibold text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($trackingEvents as $event)

                            @php
                                $status = strtoupper($event->status ?? '');
                                $badgeClass = $statusColors[$status] ?? 'bg-slate-100 text-slate-700';
                                $statusLabel = $statusLabels[$status] ?? str_replace('_', ' ', $status);
                            @endphp

                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-6 py-5">
                                    @if($event->shipment)
                                        <p class="text-sm font-bold text-slate-800">
                                            {{ $event->shipment->tracking_number }}
                                        </p>
                                        <p class="text-xs text-slate-500 mt-1">
                                            {{ $event->shipment->shipment_name }}
                                        </p>
                                    @else
                                        <span class="text-sm text-slate-400">Shipment unavailable</span>
                                    @endif
                                </td>

                                <td class="px-6 py-5">
                                    <p class="text-sm font-medium text-slate-700">
                                        {{ $event->shipment?->customer?->name ?? 'N/A' }}
                                    </p>
                                </td>

                                <td class="px-6 py-5">
                                    <p class="text-sm font-semibold text-slate-800">
                                        {{ $event->event_name }}
                                    </p>

                                    <span class="inline-flex mt-2 px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                        {{ $statusLabel }}
                                    </span>

                                    @if($event->description)
                                        <p class="text-xs text-slate-500 mt-2 max-w-xs">
                                            {{ $event->description }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-6 py-5">
                                    @if($event->location)
                                        <p class="text-sm font-medium text-slate-700">
                                            {{ $event->location->name }}
                                        </p>
                                        <p class="text-xs text-slate-500 mt-1">
                                            {{ $event->location->city }},
                                            {{ $event->location->country }}
                                        </p>
                                    @else
                                        <span class="text-sm text-slate-400">Location not available</span>
                                    @endif
                                </td>

                                <td class="px-6 py-5">
                                    @if($event->event_time)
                                        <p class="text-sm font-medium text-slate-700">
                                            {{ $event->event_time->format('d M Y') }}
                                        </p>
                                        <p class="text-xs text-slate-500 mt-1">
                                            {{ $event->event_time->format('H:i') }}
                                        </p>
                                    @else
                                        <span class="text-sm text-slate-400">N/A</span>
                                    @endif
                                </td>

                                <td class="px-6 py-5">
                                    @if($event->source === 'SYSTEM')
                                        <span class="inline-flex px-3 py-1 rounded-full bg-sky-100 text-sky-700 text-xs font-semibold">
                                            SYSTEM
                                        </span>
                                    @elseif($event->source === 'MANUAL')
                                        <span class="inline-flex px-3 py-1 rounded-full bg-purple-100 text-purple-700 text-xs font-semibold">
                                            MANUAL
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400">
                                            {{ $event->source ?? 'N/A' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-5 text-center">
                                    @if($event->shipment)
                                        <a href="{{ route('shipments.show', $event->shipment->id) }}"
                                           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-sky-50 text-sky-700 text-xs font-semibold hover:bg-sky-100 transition">
                                            View Detail
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400">Unavailable</span>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-3xl mb-4">
                                            📭
                                        </div>

                                        <h4 class="text-lg font-bold text-slate-700">
                                            No Tracking Events Found
                                        </h4>

                                        <p class="text-sm text-slate-500 mt-2 max-w-md">
                                            Belum ada aktivitas tracking yang sesuai dengan pencarian atau filter yang dipilih.
                                        </p>

                                        <a href="{{ route('tracking.index') }}"
                                           class="mt-5 px-5 py-2.5 rounded-xl bg-green-600 text-white text-sm font-semibold hover:bg-green-700 transition">
                                            Reset Filter
                                        </a>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- TRACKING PAGINATION -->
            @if($trackingEvents->hasPages())
                <div class="p-6 border-t border-slate-100">
                    {{ $trackingEvents->links() }}
                </div>
            @endif

        </section>

        <!-- INFORMATION PANEL -->
        <div class="rounded-2xl border border-sky-100 bg-sky-50 p-6">
            <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-sky-100 flex items-center justify-center text-xl shrink-0">
                    ℹ️
                </div>

                <div>
                    <h4 class="font-bold text-slate-800">
                        About Tracking & Route Management
                    </h4>

                    <p class="text-sm text-slate-600 leading-relaxed mt-2">
                        Halaman ini menggabungkan riwayat aktivitas tracking dan pengelolaan tahapan perjalanan shipment.
                        Tracking Activity mencatat perubahan status yang tersimpan di sistem, sedangkan Route & Journey
                        menampilkan segmen perjalanan berdasarkan moda transportasi, lokasi, serta jadwal keberangkatan
                        dan kedatangan.
                    </p>

                    <p class="text-xs text-slate-500 mt-3">
                        Catatan: Pembaruan jadwal dan status di halaman ini dicatat berdasarkan input pengguna.
                        Informasi tersebut belum berarti data GPS atau posisi carrier diperbarui secara otomatis.
                    </p>
                </div>
            </div>
        </div>

    </div>

</x-app-layout>
