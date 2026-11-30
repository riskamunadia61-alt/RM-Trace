
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-green-600">
                RM TRACE / LOGISTICS OPERATOR
            </p>
            <h1 class="text-2xl font-bold text-slate-800 mt-1">
                Logistics Operations Dashboard
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Pantau aktivitas dan performa pengiriman secara menyeluruh.
            </p>
        </div>
    </x-slot>

    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        {{-- WELCOME BANNER --}}
        <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-green-700 via-green-600 to-sky-600 p-7 sm:p-9 text-white shadow-lg">
            <div class="relative z-10 max-w-3xl">
                <p class="text-green-100 text-sm font-semibold uppercase tracking-wider">
                    Operations Control Center
                </p>

                <h2 class="text-2xl sm:text-3xl font-bold mt-3">
                    Welcome back, {{ Auth::user()->name }}!
                </h2>

                <p class="text-green-50 mt-3 leading-relaxed">
                    Kelola pengiriman, pantau perjalanan barang, dan tangani
                    kendala logistik melalui satu dashboard terintegrasi.
                </p>

                <div class="flex flex-wrap gap-3 mt-6">
                    <a href="{{ route('shipments.index') }}"
                       class="inline-flex items-center px-5 py-2.5 bg-white text-green-700 rounded-xl font-semibold text-sm hover:bg-green-50 transition">
                        Manage Shipments
                    </a>

                    <a href="{{ route('tracking.index') }}"
                       class="inline-flex items-center px-5 py-2.5 bg-white/15 border border-white/40 text-white rounded-xl font-semibold text-sm hover:bg-white/25 transition">
                        View Tracking
                    </a>
                </div>
            </div>

            <div class="absolute -right-10 -bottom-24 w-72 h-72 rounded-full bg-white/10"></div>
            <div class="absolute right-32 -top-20 w-48 h-48 rounded-full bg-white/10"></div>
        </section>

        {{-- STATISTICS --}}
        <section>
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Shipment Overview
                    </h2>
                    <p class="text-sm text-slate-500">
                        Ringkasan kondisi pengiriman saat ini.
                    </p>
                </div>

                <span class="text-xs font-semibold text-green-700 bg-green-100 px-3 py-1.5 rounded-full">
                    Live Database
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                {{-- TOTAL SHIPMENTS --}}
                <div class="bg-white rounded-2xl border border-sky-100 p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="w-11 h-11 rounded-xl bg-sky-100 flex items-center justify-center text-sky-700 text-xl">
                            📦
                        </div>
                        <span class="text-xs font-medium text-slate-400">
                            All Records
                        </span>
                    </div>

                    <p class="text-sm text-slate-500 mt-5">Total Shipments</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-1">
                        {{ number_format($totalShipments) }}
                    </h3>
                </div>

                {{-- IN TRANSIT --}}
                <div class="bg-white rounded-2xl border border-sky-100 p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="w-11 h-11 rounded-xl bg-blue-100 flex items-center justify-center text-blue-700 text-xl">
                            🚚
                        </div>
                        <span class="text-xs font-medium text-blue-600">
                            On Route
                        </span>
                    </div>

                    <p class="text-sm text-slate-500 mt-5">In Transit</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-1">
                        {{ number_format($inTransitShipments) }}
                    </h3>
                </div>

                {{-- DELIVERED --}}
                <div class="bg-white rounded-2xl border border-sky-100 p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="w-11 h-11 rounded-xl bg-green-100 flex items-center justify-center text-green-700 text-xl">
                            ✓
                        </div>
                        <span class="text-xs font-medium text-green-600">
                            Completed
                        </span>
                    </div>

                    <p class="text-sm text-slate-500 mt-5">Delivered</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-1">
                        {{ number_format($deliveredShipments) }}
                    </h3>
                </div>

                {{-- DELAYED --}}
                <div class="bg-white rounded-2xl border border-red-100 p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="w-11 h-11 rounded-xl bg-red-100 flex items-center justify-center text-red-700 text-xl">
                            ⚠
                        </div>
                        <span class="text-xs font-medium text-red-600">
                            Attention
                        </span>
                    </div>

                    <p class="text-sm text-slate-500 mt-5">Delayed Shipments</p>
                    <h3 class="text-3xl font-bold text-red-600 mt-1">
                        {{ number_format($delayedShipments) }}
                    </h3>
                </div>

            </div>
        </section>

        {{-- OPERATIONAL PERFORMANCE --}}
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-5">

            <div class="lg:col-span-2 bg-white rounded-2xl border border-sky-100 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-800">
                    Operational Performance
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Indikator utama aktivitas operasional.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-6">

                    <div class="rounded-xl bg-sky-50 p-5">
                        <p class="text-sm text-slate-500">Active Shipments</p>
                        <p class="text-3xl font-bold text-sky-700 mt-2">
                            {{ number_format($activeShipments) }}
                        </p>
                        <p class="text-xs text-slate-400 mt-2">
                            Pengiriman yang belum selesai.
                        </p>
                    </div>

                    <div class="rounded-xl bg-red-50 p-5">
                        <p class="text-sm text-slate-500">Open Exceptions</p>
                        <p class="text-3xl font-bold text-red-600 mt-2">
                            {{ number_format($openExceptions) }}
                        </p>
                        <p class="text-xs text-slate-400 mt-2">
                            Kendala yang memerlukan penanganan.
                        </p>
                    </div>

                </div>
            </div>

            {{-- ON TIME DELIVERY --}}
            <div class="bg-white rounded-2xl border border-green-100 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-800">
                    On-Time Delivery Rate
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Persentase pengiriman tepat waktu.
                </p>

                <div class="flex items-center justify-center py-7">
                    <div class="relative w-40 h-40 rounded-full flex items-center justify-center"
                         style="background: conic-gradient(#16a34a {{ $onTimeDeliveryRate }}%, #e2e8f0 0);">

                        <div class="w-32 h-32 rounded-full bg-white flex flex-col items-center justify-center">
                            <span class="text-3xl font-bold text-green-700">
                                {{ number_format($onTimeDeliveryRate, 1) }}%
                            </span>
                            <span class="text-xs text-slate-400">
                                On Time
                            </span>
                        </div>
                    </div>
                </div>

                <p class="text-xs text-center text-slate-400">
                    Berdasarkan pengiriman selesai yang memiliki data jadwal dan waktu aktual.
                </p>
            </div>

        </section>

        {{-- RECENT SHIPMENTS --}}
        <section class="bg-white rounded-2xl border border-sky-100 shadow-sm overflow-hidden">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-6 border-b border-sky-100">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Recent Shipments
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Daftar delapan pengiriman terbaru.
                    </p>
                </div>

                <a href="{{ route('shipments.index') }}"
                   class="text-sm font-semibold text-sky-700 hover:text-green-700">
                    View All Shipments →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-sm text-left">
                    <thead class="bg-sky-50 text-slate-600">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Shipment ID</th>
                            <th class="px-6 py-4 font-semibold">Carrier</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold">Estimated Delivery</th>
                            <th class="px-6 py-4 font-semibold">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentShipments as $shipment)
                            @php
                                $status = strtoupper($shipment->status ?? '');

                                $statusClasses = match($status) {
                                    'DELIVERED' => 'bg-green-100 text-green-700',
                                    'IN_TRANSIT' => 'bg-blue-100 text-blue-700',
                                    'DELAYED' => 'bg-red-100 text-red-700',
                                    'CANCELLED' => 'bg-slate-100 text-slate-600',
                                    'BOOKED' => 'bg-sky-100 text-sky-700',
                                    default => 'bg-amber-100 text-amber-700',
                                };
                            @endphp

                            <tr class="hover:bg-sky-50/60 transition">
                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $shipment->tracking_number ?? 'SH-' . $shipment->id }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $shipment->carrier->name ?? '—' }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $statusClasses }}">
                                        {{ ucwords(str_replace('_', ' ', strtolower($status))) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $shipment->estimated_delivery
                                        ? \Illuminate\Support\Carbon::parse($shipment->estimated_delivery)->format('d M Y, H:i')
                                        : '—' }}
                                </td>

                                <td class="px-6 py-4">
                                    <a href="{{ route('shipments.show', $shipment->id) }}"
                                       class="font-semibold text-sky-700 hover:text-green-700">
                                        Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="text-4xl mb-3">📦</div>
                                    <p class="font-semibold text-slate-700">
                                        Belum ada data pengiriman.
                                    </p>
                                    <p class="text-sm text-slate-400 mt-1">
                                        Data pengiriman akan muncul di sini setelah ditambahkan.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

        {{-- QUICK ACCESS --}}
        <section>
            <h2 class="text-lg font-bold text-slate-800 mb-4">
                Quick Access
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                <a href="{{ route('shipments.index') }}"
                   class="bg-white border border-sky-100 rounded-xl p-5 hover:border-green-300 hover:shadow-md transition">
                    <div class="text-2xl mb-3">📦</div>
                    <h3 class="font-bold text-slate-800">Shipment Management</h3>
                    <p class="text-xs text-slate-500 mt-1">
                        Kelola data pengiriman.
                    </p>
                </a>

                <a href="{{ route('tracking.index') }}"
                   class="bg-white border border-sky-100 rounded-xl p-5 hover:border-green-300 hover:shadow-md transition">
                    <div class="text-2xl mb-3">📍</div>
                    <h3 class="font-bold text-slate-800">Tracking</h3>
                    <p class="text-xs text-slate-500 mt-1">
                        Pantau perjalanan barang.
                    </p>
                </a>

                <a href="{{ route('shipment-exceptions.index') }}"
                   class="bg-white border border-red-100 rounded-xl p-5 hover:border-red-300 hover:shadow-md transition">
                    <div class="text-2xl mb-3">⚠️</div>
                    <h3 class="font-bold text-slate-800">Shipment Exceptions</h3>
                    <p class="text-xs text-slate-500 mt-1">
                        Tangani kendala pengiriman.
                    </p>
                </a>

                <a href="{{ route('reports.index') }}"
                   class="bg-white border border-green-100 rounded-xl p-5 hover:border-green-300 hover:shadow-md transition">
                    <div class="text-2xl mb-3">📊</div>
                    <h3 class="font-bold text-slate-800">Reports & Analytics</h3>
                    <p class="text-xs text-slate-500 mt-1">
                        Lihat laporan operasional.
                    </p>
                </a>

            </div>
        </section>

    </div>
</x-app-layout>
