
<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
    crossorigin=""
/>

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Detail Shipment
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Informasi pengiriman, data pelanggan, dan riwayat perjalanan.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('shipments.index') }}"
                   class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold text-sm">
                    Kembali
                </a>

                <a href="{{ route('shipments.edit', $shipment->id) }}"
                   class="px-4 py-2 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 font-semibold text-sm">
                    Edit Shipment
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Ringkasan Shipment --}}
            <div class="bg-gradient-to-r from-emerald-600 to-sky-500 rounded-2xl p-6 lg:p-8 text-white shadow-lg">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                    <div>
                        <p class="text-sm text-white/80">Tracking Number</p>
                        <h3 class="text-2xl lg:text-3xl font-bold mt-1">
                            {{ $shipment->tracking_number }}
                        </h3>
                        <p class="mt-2 text-white/90">
                            {{ $shipment->shipment_name }}
                        </p>
                    </div>

                    <div class="flex flex-col sm:items-end gap-2">
                        <span class="inline-flex w-fit px-4 py-2 rounded-full bg-white/20 border border-white/30 text-sm font-bold">
                            {{ str_replace('_', ' ', $shipment->status) }}
                        </span>

                        <p class="text-sm text-white/80">
                            Dibuat {{ $shipment->created_at?->format('d M Y, H:i') ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- ETA & Delay Detection --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            ETA & Delay Detection
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Pemantauan estimasi waktu dan keterlambatan pengiriman.
                        </p>
                    </div>

                    <span class="inline-flex w-fit px-3 py-2 rounded-full text-xs font-bold
                        {{ $delayInfo['status'] === 'DELAYED' ? 'bg-red-100 text-red-700' : '' }}
                        {{ in_array($delayInfo['status'], ['ON_TIME', 'ON_SCHEDULE', 'EARLY']) ? 'bg-emerald-100 text-emerald-700' : '' }}
                        {{ $delayInfo['status'] === 'UNKNOWN' ? 'bg-slate-100 text-slate-600' : '' }}">
                        {{ $delayInfo['status_label'] }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                    <div class="rounded-xl bg-sky-50 border border-sky-100 p-4">
                        <p class="text-xs font-semibold text-sky-600 uppercase">
                            Estimated Delivery
                        </p>
                        <p class="text-lg font-bold text-slate-800 mt-2">
                            {{ $shipment->estimated_delivery?->format('d M Y') ?? '-' }}
                        </p>
                        <p class="text-sm text-slate-500 mt-1">
                            {{ $shipment->estimated_delivery?->format('H:i') ?? 'Belum tersedia' }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-amber-50 border border-amber-100 p-4">
                        <p class="text-xs font-semibold text-amber-600 uppercase">
                            Delay Duration
                        </p>
                        <p class="text-2xl font-bold text-slate-800 mt-2">
                            {{ $delayInfo['delay_hours'] }}
                            <span class="text-sm font-medium">jam</span>
                        </p>
                        <p class="text-sm text-slate-500 mt-1">
                            @if ($delayInfo['status'] === 'DELAYED')
                                Durasi keterlambatan
                            @elseif ($delayInfo['status'] === 'EARLY')
                                Pengiriman lebih awal
                            @else
                                Belum ada keterlambatan
                            @endif
                        </p>
                    </div>

                    <div class="rounded-xl bg-violet-50 border border-violet-100 p-4">
                        <p class="text-xs font-semibold text-violet-600 uppercase">
                            Scenario Threshold
                        </p>
                        <p class="text-2xl font-bold text-slate-800 mt-2">
                            {{ $delayInfo['threshold_hours'] ?? '-' }}
                            <span class="text-sm font-medium">jam</span>
                        </p>
                        <p class="text-sm text-slate-500 mt-1">
                            Batas keterlambatan skenario
                        </p>
                    </div>

                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                        <p class="text-xs font-semibold text-slate-500 uppercase">
                            Delay Severity
                        </p>
                        <p class="text-2xl font-bold mt-2
                            {{ $delayInfo['severity'] === 'HIGH' ? 'text-red-600' : '' }}
                            {{ $delayInfo['severity'] === 'MEDIUM' ? 'text-amber-600' : '' }}
                            {{ $delayInfo['severity'] === 'LOW' ? 'text-emerald-600' : '' }}">
                            {{ $delayInfo['severity_label'] ?? '-' }}
                        </p>
                        <p class="text-sm text-slate-500 mt-1">
                            Tingkat keterlambatan
                        </p>
                    </div>
                </div>

                <div class="mt-5 p-4 rounded-xl
                    {{ $delayInfo['threshold_exceeded'] ? 'bg-red-50 border border-red-200' : 'bg-slate-50 border border-slate-200' }}">

                    @if ($delayInfo['status'] === 'UNKNOWN')
                        <p class="font-semibold text-slate-700">
                            Data estimasi belum tersedia.
                        </p>
                        <p class="text-sm text-slate-500 mt-1">
                            Sistem belum dapat menghitung keterlambatan shipment ini.
                        </p>

                    @elseif ($delayInfo['threshold_exceeded'])
                        <p class="font-bold text-red-700">
                            Peringatan: Batas keterlambatan telah terlampaui!
                        </p>
                        <p class="text-sm text-red-600 mt-1">
                            Keterlambatan telah melewati batas
                            {{ $delayInfo['threshold_hours'] }} jam
                            berdasarkan skenario pengiriman
                            {{ $shipment->scenario?->code ?? '' }}.
                        </p>

                    @elseif ($delayInfo['status'] === 'DELAYED')
                        <p class="font-semibold text-amber-700">
                            Shipment mengalami keterlambatan.
                        </p>
                        <p class="text-sm text-amber-600 mt-1">
                            Namun, durasi keterlambatan belum melewati batas skenario.
                        </p>

                    @elseif ($delayInfo['status'] === 'EARLY')
                        <p class="font-semibold text-emerald-700">
                            Shipment berhasil diselesaikan lebih awal.
                        </p>

                    @else
                        <p class="font-semibold text-emerald-700">
                            Shipment masih sesuai jadwal.
                        </p>
                        <p class="text-sm text-emerald-600 mt-1">
                            Belum ditemukan keterlambatan berdasarkan estimasi pengiriman.
                        </p>
                    @endif
                </div>

                <p class="text-xs text-slate-400 mt-4">
                    Aturan severity saat ini: LOW (0–6 jam), MEDIUM (lebih dari 6–24 jam),
                    HIGH (lebih dari 24 jam). Batas peringatan mengikuti skenario pengiriman.
                </p>
            </div>

            {{-- Informasi Pengirim dan Penerima --}}
            <div class="space-y-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">
                        Informasi Pengirim & Penerima
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Data pihak yang menyerahkan dan menerima barang.
                    </p>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

                    {{-- Pengirim --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800">
                                    Informasi Pengirim
                                </h4>
                                <p class="text-xs text-slate-400">
                                    Sender Information
                                </p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-slate-400">Nama Pengirim</p>
                                <p class="font-semibold text-slate-800">
                                    {{ $shipment->sender_name ?: '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-slate-400">Nomor Telepon</p>
                                <p class="font-semibold text-slate-800">
                                    {{ $shipment->sender_phone ?: '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-slate-400">Alamat Lengkap</p>
                                <p class="font-semibold text-slate-800 leading-relaxed">
                                    {{ $shipment->sender_address ?: '-' }}
                                </p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-slate-400">Kota</p>
                                    <p class="font-semibold text-slate-800">
                                        {{ $shipment->sender_city ?: '-' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-slate-400">Negara</p>
                                    <p class="font-semibold text-slate-800">
                                        {{ $shipment->sender_country ?: '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Penerima --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-11 h-11 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17 20h5V4H2v16h5m10 0v-5a4 4 0 00-8 0v5m8 0H9m8 0h-8m4-10a3 3 0 110-6 3 3 0 010 6z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800">
                                    Informasi Penerima
                                </h4>
                                <p class="text-xs text-slate-400">
                                    Recipient Information
                                </p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-slate-400">Nama Penerima</p>
                                <p class="font-semibold text-slate-800">
                                    {{ $shipment->recipient_name ?: '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-slate-400">Nomor Telepon</p>
                                <p class="font-semibold text-slate-800">
                                    {{ $shipment->recipient_phone ?: '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-slate-400">Alamat Lengkap</p>
                                <p class="font-semibold text-slate-800 leading-relaxed">
                                    {{ $shipment->recipient_address ?: '-' }}
                                </p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-slate-400">Kota</p>
                                    <p class="font-semibold text-slate-800">
                                        {{ $shipment->recipient_city ?: '-' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-slate-400">Negara</p>
                                    <p class="font-semibold text-slate-800">
                                        {{ $shipment->recipient_country ?: '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informasi Pengiriman --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-5">
                    Informasi Pengiriman
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
                    <div>
                        <p class="text-sm text-slate-400">Nama Shipment</p>
                        <p class="font-semibold text-slate-700 mt-1">
                            {{ $shipment->shipment_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">Customer</p>
                        <p class="font-semibold text-slate-700 mt-1">
                            {{ $shipment->customer?->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">Carrier</p>
                        <p class="font-semibold text-slate-700 mt-1">
                            {{ $shipment->carrier?->name ?? 'Belum ditentukan' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">Scenario</p>
                        <p class="font-semibold text-slate-700 mt-1">
                            {{ $shipment->scenario?->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">Jenis Cargo</p>
                        <p class="font-semibold text-slate-700 mt-1">
                            {{ $shipment->cargo_type ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">Berat</p>
                        <p class="font-semibold text-slate-700 mt-1">
                            {{ $shipment->weight !== null ? $shipment->weight . ' kg' : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">Volume</p>
                        <p class="font-semibold text-slate-700 mt-1">
                            {{ $shipment->volume !== null ? $shipment->volume . ' m³' : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">Status</p>
                        <p class="font-semibold text-slate-700 mt-1">
                            {{ str_replace('_', ' ', $shipment->status) }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Jadwal Pengiriman --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-5">
                    Jadwal Pengiriman
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="rounded-xl bg-slate-50 border border-slate-100 p-4">
                        <p class="text-xs font-semibold text-slate-400 uppercase">
                            Expected Departure
                        </p>
                        <p class="font-bold text-slate-800 mt-2">
                            {{ $shipment->expected_departure?->format('d M Y, H:i') ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-sky-50 border border-sky-100 p-4">
                        <p class="text-xs font-semibold text-sky-600 uppercase">
                            Estimated Delivery
                        </p>
                        <p class="font-bold text-slate-800 mt-2">
                            {{ $shipment->estimated_delivery?->format('d M Y, H:i') ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-emerald-50 border border-emerald-100 p-4">
                        <p class="text-xs font-semibold text-emerald-600 uppercase">
                            Actual Delivery
                        </p>
                        <p class="font-bold text-slate-800 mt-2">
                            {{ $shipment->actual_delivery?->format('d M Y, H:i') ?? 'Belum diterima' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- JADWAL SEGMEN PERJALANAN --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            Jadwal Segmen Perjalanan
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Atur jadwal keberangkatan dan kedatangan setiap tahapan perjalanan shipment.
                        </p>
                    </div>

                    <span class="px-3 py-2 rounded-full bg-sky-50 text-sky-700 text-xs font-bold w-fit">
                        {{ $shipment->shipmentRoutes->count() }} Segmen Perjalanan
                    </span>
                </div>

                @if ($shipment->shipmentRoutes->isEmpty())
                    <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 p-8 text-center">
                        <p class="font-semibold text-slate-700">
                            Belum Ada Segmen Perjalanan
                        </p>
                        <p class="text-sm text-slate-500 mt-2">
                            Tambahkan segmen perjalanan terlebih dahulu agar jadwal dapat diatur.
                        </p>
                    </div>
                @else
                    <div class="space-y-6">
                        @foreach ($shipment->shipmentRoutes as $route)
                            <div class="rounded-xl border border-slate-200 overflow-hidden">

                                {{-- Header Segmen --}}
                                <div class="bg-gradient-to-r from-emerald-50 to-sky-50 p-5">
                                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                                <span class="px-3 py-1 rounded-full bg-white text-emerald-700 text-xs font-bold border border-emerald-100">
                                                    Segmen {{ $route->sequence }}
                                                </span>

                                                <span class="px-3 py-1 rounded-full bg-sky-100 text-sky-700 text-xs font-bold">
                                                    {{ strtoupper($route->transport_mode) }}
                                                </span>

                                                <span @class([
                                                    'px-3 py-1 rounded-full text-xs font-bold',
                                                    'bg-emerald-100 text-emerald-700' => $route->status === 'COMPLETED',
                                                    'bg-sky-100 text-sky-700' => $route->status === 'IN_TRANSIT',
                                                    'bg-amber-100 text-amber-700' => $route->status === 'PENDING',
                                                    'bg-red-100 text-red-700' => $route->status === 'CANCELLED',
                                                ])>
                                                    {{ str_replace('_', ' ', $route->status) }}
                                                </span>
                                            </div>

                                            <h4 class="font-bold text-slate-800">
                                                {{ $route->originLocation?->name ?? 'Lokasi asal belum ditentukan' }}
                                                <span class="text-sky-600 mx-1">→</span>
                                                {{ $route->destinationLocation?->name ?? 'Lokasi tujuan belum ditentukan' }}
                                            </h4>

                                            <p class="text-sm text-slate-500 mt-1">
                                                {{ $route->originLocation?->city ?? '-' }},
                                                {{ $route->originLocation?->country ?? '-' }}
                                                →
                                                {{ $route->destinationLocation?->city ?? '-' }},
                                                {{ $route->destinationLocation?->country ?? '-' }}
                                            </p>
                                        </div>

                                        <div class="text-sm text-slate-500">
                                            @if ($route->distance_km !== null)
                                                <p>
                                                    Jarak:
                                                    <strong class="text-slate-700">
                                                        {{ number_format((float) $route->distance_km, 2) }} km
                                                    </strong>
                                                </p>
                                            @endif

                                            @if ($route->estimated_duration_minutes !== null)
                                                <p class="mt-1">
                                                    Estimasi durasi:
                                                    <strong class="text-slate-700">
                                                        {{ floor($route->estimated_duration_minutes / 60) }} jam
                                                        {{ $route->estimated_duration_minutes % 60 }} menit
                                                    </strong>
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Form Jadwal --}}
                                <div class="p-5">
                                    <form
                                        action="{{ route('shipments.routes.schedule.update', [$shipment->id, $route->id]) }}"
                                        method="POST"
                                        class="space-y-5"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                            <div>
                                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                                    Estimasi Keberangkatan
                                                </label>

                                                <input
                                                    type="datetime-local"
                                                    name="estimated_departure"
                                                    value="{{ old('estimated_departure', $route->estimated_departure?->format('Y-m-d\TH:i')) }}"
                                                    class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500"
                                                >

                                                @error('estimated_departure')
                                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div>
                                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                                    Keberangkatan Aktual
                                                </label>

                                                <input
                                                    type="datetime-local"
                                                    name="actual_departure"
                                                    value="{{ old('actual_departure', $route->actual_departure?->format('Y-m-d\TH:i')) }}"
                                                    class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500"
                                                >

                                                @error('actual_departure')
                                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div>
                                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                                    Estimasi Kedatangan
                                                </label>

                                                <input
                                                    type="datetime-local"
                                                    name="estimated_arrival"
                                                    value="{{ old('estimated_arrival', $route->estimated_arrival?->format('Y-m-d\TH:i')) }}"
                                                    class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500"
                                                >

                                                @error('estimated_arrival')
                                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div>
                                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                                    Kedatangan Aktual
                                                </label>

                                                <input
                                                    type="datetime-local"
                                                    name="actual_arrival"
                                                    value="{{ old('actual_arrival', $route->actual_arrival?->format('Y-m-d\TH:i')) }}"
                                                    class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500"
                                                >

                                                @error('actual_arrival')
                                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                                Status Perjalanan
                                            </label>

                                            <select
                                                name="status"
                                                required
                                                class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500"
                                            >
                                                <option value="PENDING" @selected(old('status', $route->status) === 'PENDING')>
                                                    Pending
                                                </option>
                                                <option value="IN_TRANSIT" @selected(old('status', $route->status) === 'IN_TRANSIT')>
                                                    In Transit
                                                </option>
                                                <option value="COMPLETED" @selected(old('status', $route->status) === 'COMPLETED')>
                                                    Completed
                                                </option>
                                                <option value="CANCELLED" @selected(old('status', $route->status) === 'CANCELLED')>
                                                    Cancelled
                                                </option>
                                            </select>

                                            @error('status')
                                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-slate-100">
                                            <p class="text-xs text-slate-400">
                                                Waktu aktual dapat dikosongkan sampai aktivitas benar-benar terjadi.
                                            </p>

                                            <button
                                                type="submit"
                                                class="px-5 py-3 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition"
                                            >
                                                Simpan Jadwal Segmen {{ $route->sequence }}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Deskripsi --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-3">
                    Deskripsi
                </h3>
                <p class="text-slate-600 leading-relaxed">
                    {{ $shipment->description ?: 'Tidak ada deskripsi untuk shipment ini.' }}
                </p>
            </div>

            {{-- Update Shipment Status --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-2">
                    Update Shipment Status
                </h3>
                <p class="text-sm text-slate-500 mb-5">
                    Perbarui perkembangan pengiriman sesuai tahapan perjalanan.
                </p>

                @php
                    $nextStatuses = [
                        'CREATED' => ['BOOKED' => 'Booked'],
                        'BOOKED' => ['PICKED_UP' => 'Picked Up'],
                        'PICKED_UP' => ['IN_TRANSIT' => 'In Transit'],
                        'IN_TRANSIT' => ['DELIVERED' => 'Delivered'],
                    ];

                    $availableStatuses = $nextStatuses[$shipment->status] ?? [];
                @endphp

                @if (count($availableStatuses) > 0)
                    <form action="{{ route('shipments.status.update', $shipment->id) }}"
                          method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="status" class="block text-sm font-semibold text-slate-700 mb-2">
                                Status Berikutnya
                            </label>
                            <select name="status" id="status" required
                                    class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="">Pilih status berikutnya</option>
                                @foreach ($availableStatuses as $value => $label)
                                    <option value="{{ $value }}" @selected(old('status') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Lokasi Operasional --}}
                        <div>
                            <label for="location_id" class="block text-sm font-semibold text-slate-700 mb-2">
                                Lokasi Operasional (Opsional)
                            </label>

                            <select name="location_id" id="location_id"
                                    class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="">Pilih lokasi operasional (jika tersedia)</option>

                                @foreach ($locations as $location)
                                    <option value="{{ $location->id }}"
                                        @selected(old('location_id') == $location->id)>
                                        {{ $location->name }} — {{ $location->city }}, {{ $location->country }}
                                    </option>
                                @endforeach
                            </select>

                            @error('location_id')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status_description" class="block text-sm font-semibold text-slate-700 mb-2">
                                Catatan Perjalanan (Opsional)
                            </label>
                            <textarea name="description" id="status_description" rows="3"
                                      placeholder="Contoh: Barang telah tiba di gudang keberangkatan."
                                      class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="px-5 py-3 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition">
                            Perbarui Status
                        </button>
                    </form>
                @else
                    <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4">
                        <p class="font-semibold text-emerald-700">
                            Shipment telah selesai.
                        </p>
                        <p class="text-sm text-emerald-600 mt-1">
                            Status DELIVERED merupakan tahap akhir perjalanan shipment.
                        </p>
                    </div>
                @endif
            </div>

            {{-- Daftar Barang --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-slate-800">
                        Daftar Barang
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Kelola barang yang terdapat dalam pengiriman ini.
                    </p>
                </div>

                {{-- Form Tambah Barang --}}
                <div class="bg-slate-50 border border-slate-100 rounded-xl p-5 mb-6">
                    <h4 class="font-bold text-slate-800 mb-4">
                        Tambah Barang Baru
                    </h4>

                    <form action="{{ route('shipments.items.store', $shipment->id) }}"
                          method="POST" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Nama Barang *
                                </label>
                                <input type="text" name="item_name"
                                       value="{{ old('item_name') }}" required
                                       placeholder="Contoh: Laptop"
                                       class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">
                                @error('item_name')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Jumlah *
                                </label>
                                <input type="number" name="quantity"
                                       value="{{ old('quantity') }}" min="1" required
                                       placeholder="Contoh: 10"
                                       class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">
                                @error('quantity')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Berat per Barang (kg)
                                </label>
                                <input type="number" name="weight"
                                       value="{{ old('weight') }}" min="0" step="0.01"
                                       placeholder="Contoh: 2.50"
                                       class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">
                                @error('weight')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Deskripsi
                                </label>
                                <input type="text" name="description"
                                       value="{{ old('description') }}"
                                       placeholder="Keterangan barang"
                                       class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">
                                @error('description')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <button type="submit"
                                class="px-5 py-3 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition">
                            + Tambahkan Barang
                        </button>
                    </form>
                </div>

                {{-- Tabel Barang --}}
                @if ($shipment->shipmentItems->isEmpty())
                    <div class="text-center py-8 border border-dashed border-slate-200 rounded-xl">
                        <p class="text-slate-400">
                            Belum ada barang yang terdaftar pada shipment ini.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Nama Barang</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Deskripsi</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Jumlah</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-slate-500 uppercase">Berat</th>
                                    <th class="px-4 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach ($shipment->shipmentItems as $item)
                                    <tr>
                                        <td class="px-4 py-4 text-sm font-semibold text-slate-700">
                                            {{ $item->item_name }}
                                        </td>
                                        <td class="px-4 py-4 text-sm text-slate-500">
                                            {{ $item->description ?? '-' }}
                                        </td>
                                        <td class="px-4 py-4 text-sm text-slate-700">
                                            {{ $item->quantity }}
                                        </td>
                                        <td class="px-4 py-4 text-sm text-slate-700">
                                            {{ $item->weight !== null ? $item->weight . ' kg' : '-' }}
                                        </td>
                                        <td class="px-4 py-4">
                                            <div class="flex justify-center gap-2">
                                                <button type="button"
                                                        onclick="document.getElementById('edit-item-{{ $item->id }}').classList.toggle('hidden')"
                                                        class="px-3 py-2 rounded-lg bg-sky-100 text-sky-700 text-xs font-semibold hover:bg-sky-200">
                                                    Edit
                                                </button>

                                                <form action="{{ route('shipments.items.destroy', [$shipment->id, $item->id]) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Apakah kamu yakin ingin menghapus barang ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="px-3 py-2 rounded-lg bg-red-100 text-red-700 text-xs font-semibold hover:bg-red-200">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                    {{-- Form Edit Barang --}}
                                    <tr id="edit-item-{{ $item->id }}" class="hidden bg-sky-50/50">
                                        <td colspan="5" class="px-4 py-5">
                                            <form action="{{ route('shipments.items.update', [$shipment->id, $item->id]) }}"
                                                  method="POST" class="space-y-4">
                                                @csrf
                                                @method('PUT')

                                                <h4 class="font-bold text-slate-800">
                                                    Edit Barang: {{ $item->item_name }}
                                                </h4>

                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Barang</label>
                                                        <input type="text" name="item_name"
                                                               value="{{ $item->item_name }}" required
                                                               class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-semibold text-slate-700 mb-2">Jumlah</label>
                                                        <input type="number" name="quantity"
                                                               value="{{ $item->quantity }}" min="1" required
                                                               class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-semibold text-slate-700 mb-2">Berat (kg)</label>
                                                        <input type="number" name="weight"
                                                               value="{{ $item->weight }}" min="0" step="0.01"
                                                               class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi</label>
                                                        <input type="text" name="description"
                                                               value="{{ $item->description }}"
                                                               class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">
                                                    </div>
                                                </div>

                                                <button type="submit"
                                                        class="px-5 py-3 rounded-xl bg-sky-600 text-white font-semibold hover:bg-sky-700">
                                                    Simpan Perubahan
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Tracking Map --}}
            @php
                $plannedRoutes = $plannedRoutes ?? collect();
                $hasTrackingLocations = $mapLocations->isNotEmpty();
                $hasPlannedRoutes = $plannedRoutes->isNotEmpty();
                $hasMapData = $hasTrackingLocations || $hasPlannedRoutes;
            @endphp

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            Tracking Map
                        </h3>

                        <p class="text-sm text-slate-500 mt-1">
                            Peta rute perjalanan shipment dan lokasi tracking yang tercatat.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <span class="inline-flex w-fit px-3 py-2 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">
                            {{ $plannedRoutes->count() }} Segmen Rute
                        </span>

                        <span class="inline-flex w-fit px-3 py-2 rounded-full bg-sky-50 text-sky-700 text-xs font-bold">
                            {{ $mapLocations->count() }} Lokasi Tracking
                        </span>
                    </div>
                </div>

                @if ($hasMapData)

                    <div
                        id="shipment-tracking-map"
                        class="w-full rounded-xl border border-slate-200 overflow-hidden"
                        style="height: 460px; z-index: 1;"
                    ></div>

                    <div class="flex flex-wrap gap-x-6 gap-y-3 mt-4 text-sm text-slate-600">

                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                            Titik rute perjalanan
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="w-8 h-1 rounded-full bg-emerald-500"></span>
                            Rute perjalanan direncanakan
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-sky-500"></span>
                            Lokasi tracking
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="w-8 border-t-2 border-dashed border-sky-500"></span>
                            Jalur antar lokasi tracking
                        </div>

                    </div>

                    <p class="text-xs text-slate-400 mt-3">
                        Garis hijau menghubungkan lokasi asal dan tujuan setiap segmen rute yang direncanakan.
                        Garis biru putus-putus menunjukkan hubungan antar lokasi tracking berdasarkan waktu aktivitas.
                        Garis rute hijau merupakan visualisasi antar titik koordinat, bukan jalur navigasi transportasi aktual.
                    </p>

                @else

                    <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 py-12 px-5 text-center">
                        <div class="text-4xl mb-3">🗺️</div>

                        <h4 class="font-bold text-slate-700">
                            Belum Ada Data Lokasi untuk Peta
                        </h4>

                        <p class="text-sm text-slate-500 mt-2 max-w-xl mx-auto">
                            Peta akan menampilkan rute setelah segmen perjalanan memiliki lokasi asal dan tujuan
                            dengan koordinat latitude dan longitude yang valid. Lokasi tracking akan ditampilkan
                            setelah aktivitas shipment dicatat.
                        </p>
                    </div>

                @endif
            </div>

            {{-- Tracking Timeline --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-slate-800">
                        Tracking Timeline
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Riwayat aktivitas dan lokasi operasional selama perjalanan shipment.
                    </p>
                </div>

                @forelse ($shipment->trackingEvents as $event)
                    <div class="relative flex gap-4 pb-7 last:pb-0">
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>

                            @if (!$loop->last)
                                <div class="w-0.5 flex-1 bg-emerald-100 mt-2"></div>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                                <h4 class="font-bold text-slate-800">
                                    {{ $event->event_name }}
                                </h4>
                                <span class="text-xs text-slate-400">
                                    {{ $event->event_time?->format('d M Y, H:i') ?? '-' }}
                                </span>
                            </div>

                            <p class="text-sm text-emerald-600 font-semibold mt-1">
                                {{ str_replace('_', ' ', $event->status) }}
                            </p>

                            <p class="text-sm text-slate-600 mt-2">
                                {{ $event->description ?: 'Tidak ada deskripsi aktivitas.' }}
                            </p>

                            @if ($event->location)
                                <div class="mt-3 p-3 rounded-xl bg-sky-50 border border-sky-100">
                                    <p class="text-xs font-semibold text-sky-600 uppercase">
                                        Lokasi Operasional
                                    </p>
                                    <p class="text-sm font-semibold text-slate-800 mt-1">
                                        {{ $event->location->name }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $event->location->city }},
                                        {{ $event->location->country }}
                                    </p>
                                    @if ($event->location->location_type)
                                        <p class="text-xs text-slate-500 mt-1">
                                            Tipe: {{ str_replace('_', ' ', $event->location->location_type) }}
                                        </p>
                                    @endif
                                </div>
                            @else
                                <p class="text-xs text-slate-400 mt-2">
                                    Lokasi operasional belum dicatat pada aktivitas ini.
                                </p>
                            @endif

                            <p class="text-xs text-slate-400 mt-2">
                                Sumber: {{ $event->source ?? '-' }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-slate-400 border border-dashed border-slate-200 rounded-xl">
                        Belum ada riwayat tracking untuk shipment ini.
                    </div>
                @endforelse
            </div>

            {{-- Shipment Exceptions --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-slate-800">
                        Shipment Exceptions
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Catat dan kelola kendala yang terjadi selama proses pengiriman.
                    </p>
                </div>

                {{-- Pesan Validasi --}}
                @if ($errors->any())
                    <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200">
                        <p class="font-semibold text-red-700 mb-2">
                            Ada data yang perlu diperiksa:
                        </p>
                        <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form Tambah Exception --}}
                <div class="bg-slate-50 border border-slate-100 rounded-xl p-5 mb-6">
                    <h4 class="font-bold text-slate-800 mb-4">
                        + Tambahkan Exception Baru
                    </h4>

                    <form action="{{ route('shipments.exceptions.store', $shipment->id) }}"
                          method="POST" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Jenis Exception *
                                </label>
                                <select name="exception_type" required
                                        class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">
                                    <option value="">Pilih jenis exception</option>
                                    @foreach ([
                                        'CUSTOMS_HOLD' => 'Customs Hold',
                                        'WEATHER_DELAY' => 'Weather Delay',
                                        'PORT_CONGESTION' => 'Port Congestion',
                                        'DAMAGED' => 'Damaged',
                                        'MISROUTED' => 'Misrouted',
                                        'DOCUMENTATION_ISSUE' => 'Documentation Issue',
                                    ] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('exception_type') === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Tingkat Keparahan *
                                </label>
                                <select name="severity" required
                                        class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">
                                    <option value="">Pilih severity</option>
                                    <option value="LOW" @selected(old('severity') === 'LOW')>LOW</option>
                                    <option value="MEDIUM" @selected(old('severity') === 'MEDIUM')>MEDIUM</option>
                                    <option value="HIGH" @selected(old('severity') === 'HIGH')>HIGH</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Deskripsi Kendala *
                            </label>
                            <textarea name="description" rows="3" required maxlength="1000"
                                      placeholder="Jelaskan kendala yang terjadi pada pengiriman..."
                                      class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">{{ old('description') }}</textarea>
                        </div>

                        <button type="submit"
                                class="px-5 py-3 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition">
                            + Tambahkan Exception
                        </button>
                    </form>
                </div>

                {{-- Daftar Exception --}}
                <div class="space-y-4">
                    @forelse ($shipment->shipmentExceptions as $exception)
                        <div class="border border-slate-200 rounded-xl p-5">
                            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                                <div class="flex-1">
                                    <div class="flex flex-wrap items-center gap-2 mb-3">
                                        <h4 class="font-bold text-slate-800">
                                            {{ str_replace('_', ' ', $exception->exception_type) }}
                                        </h4>

                                        <span @class([
                                            'px-3 py-1 rounded-full text-xs font-bold',
                                            'bg-emerald-100 text-emerald-700' => $exception->severity === 'LOW',
                                            'bg-amber-100 text-amber-700' => $exception->severity === 'MEDIUM',
                                            'bg-red-100 text-red-700' => $exception->severity === 'HIGH',
                                        ])>
                                            {{ $exception->severity }}
                                        </span>

                                        <span @class([
                                            'px-3 py-1 rounded-full text-xs font-bold',
                                            'bg-red-100 text-red-700' => $exception->status === 'OPEN',
                                            'bg-sky-100 text-sky-700' => $exception->status === 'INVESTIGATING',
                                            'bg-emerald-100 text-emerald-700' => $exception->status === 'RESOLVED',
                                        ])>
                                            {{ $exception->status }}
                                        </span>
                                    </div>

                                    <p class="text-sm text-slate-600 leading-relaxed">
                                        {{ $exception->description }}
                                    </p>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-4">
                                        <div>
                                            <p class="text-xs text-slate-400">Waktu Dilaporkan</p>
                                            <p class="text-sm font-semibold text-slate-700 mt-1">
                                                {{ $exception->reported_at?->format('d M Y, H:i') ?? '-' }}
                                            </p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-slate-400">Waktu Diselesaikan</p>
                                            <p class="text-sm font-semibold text-slate-700 mt-1">
                                                {{ $exception->resolved_at?->format('d M Y, H:i') ?? 'Belum diselesaikan' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex gap-2 shrink-0">
                                    <button type="button"
                                            onclick="document.getElementById('edit-exception-{{ $exception->id }}').classList.toggle('hidden')"
                                            class="px-4 py-2 rounded-lg bg-sky-100 text-sky-700 text-sm font-semibold hover:bg-sky-200">
                                        Edit
                                    </button>

                                    <form action="{{ route('shipments.exceptions.destroy', [$shipment->id, $exception->id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah kamu yakin ingin menghapus exception ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-4 py-2 rounded-lg bg-red-100 text-red-700 text-sm font-semibold hover:bg-red-200">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>

                            {{-- Form Edit Exception --}}
                            <div id="edit-exception-{{ $exception->id }}"
                                 class="hidden mt-5 pt-5 border-t border-slate-200">
                                <h4 class="font-bold text-slate-800 mb-4">
                                    Edit Shipment Exception
                                </h4>

                                <form action="{{ route('shipments.exceptions.update', [$shipment->id, $exception->id]) }}"
                                      method="POST" class="space-y-4">
                                    @csrf
                                    @method('PUT')

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                                Jenis Exception
                                            </label>
                                            <select name="exception_type" required
                                                    class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">
                                                @foreach ([
                                                    'CUSTOMS_HOLD' => 'Customs Hold',
                                                    'WEATHER_DELAY' => 'Weather Delay',
                                                    'PORT_CONGESTION' => 'Port Congestion',
                                                    'DAMAGED' => 'Damaged',
                                                    'MISROUTED' => 'Misrouted',
                                                    'DOCUMENTATION_ISSUE' => 'Documentation Issue',
                                                ] as $value => $label)
                                                    <option value="{{ $value }}"
                                                        @selected($exception->exception_type === $value)>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                                Tingkat Keparahan
                                            </label>
                                            <select name="severity" required
                                                    class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">
                                                <option value="LOW" @selected($exception->severity === 'LOW')>LOW</option>
                                                <option value="MEDIUM" @selected($exception->severity === 'MEDIUM')>MEDIUM</option>
                                                <option value="HIGH" @selected($exception->severity === 'HIGH')>HIGH</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                                Status Penanganan
                                            </label>
                                            <select name="status" required
                                                    class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">
                                                <option value="OPEN" @selected($exception->status === 'OPEN')>Open</option>
                                                <option value="INVESTIGATING" @selected($exception->status === 'INVESTIGATING')>Investigating</option>
                                                <option value="RESOLVED" @selected($exception->status === 'RESOLVED')>Resolved</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                                            Deskripsi Kendala
                                        </label>
                                        <textarea name="description" rows="3" required maxlength="1000"
                                                  class="w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring-emerald-500">{{ $exception->description }}</textarea>
                                    </div>

                                    <div class="flex flex-wrap gap-2">
                                        <button type="submit"
                                                class="px-5 py-3 rounded-xl bg-sky-600 text-white font-semibold hover:bg-sky-700 transition">
                                            Simpan Perubahan
                                        </button>

                                        <button type="button"
                                                onclick="document.getElementById('edit-exception-{{ $exception->id }}').classList.add('hidden')"
                                                class="px-5 py-3 rounded-xl bg-slate-200 text-slate-700 font-semibold hover:bg-slate-300 transition">
                                            Batal
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10 border border-dashed border-slate-200 rounded-xl">
                            <div class="text-3xl mb-3">!</div>
                            <p class="font-semibold text-slate-600">
                                Belum Ada Shipment Exception
                            </p>
                            <p class="text-sm text-slate-400 mt-1">
                                Jika terjadi kendala pengiriman, kamu dapat mencatatnya melalui formulir di atas.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    {{-- Leaflet JavaScript dan inisialisasi peta --}}
    @if ($hasMapData)

        <script
            src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""
        ></script>

        <script>
            function initializeShipmentTrackingMap() {

                const trackingPoints = @json($mapLocations);
                const plannedRoutes = @json($plannedRoutes);

                const mapElement = document.getElementById(
                    'shipment-tracking-map'
                );

                if (
                    !mapElement ||
                    typeof L === 'undefined' ||
                    mapElement.dataset.initialized === 'true'
                ) {
                    return;
                }

                mapElement.dataset.initialized = 'true';

                // Membuat peta.
                const map = L.map('shipment-tracking-map', {
                    scrollWheelZoom: false
                });

                // Menggunakan peta OpenStreetMap.
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                // Mengamankan data yang ditampilkan pada popup.
                function escapeHtml(value) {
                    return String(value ?? '').replace(/[&<>"']/g, function (char) {
                        return {
                            '&': '&amp;',
                            '<': '&lt;',
                            '>': '&gt;',
                            '"': '&quot;',
                            "'": '&#039;'
                        }[char];
                    });
                }

                // Menyimpan seluruh koordinat untuk pengaturan zoom.
                const allCoordinates = [];

                /*
                 * BAGIAN 1:
                 * MENAMPILKAN RUTE PERJALANAN DARI SHIPMENT ROUTES.
                 */

                plannedRoutes.forEach(function (route) {

                    if (!route.origin || !route.destination) {
                        return;
                    }

                    const originLat = Number(route.origin.latitude);
                    const originLng = Number(route.origin.longitude);

                    const destinationLat = Number(route.destination.latitude);
                    const destinationLng = Number(route.destination.longitude);

                    const validOrigin =
                        Number.isFinite(originLat) &&
                        Number.isFinite(originLng) &&
                        originLat >= -90 &&
                        originLat <= 90 &&
                        originLng >= -180 &&
                        originLng <= 180;

                    const validDestination =
                        Number.isFinite(destinationLat) &&
                        Number.isFinite(destinationLng) &&
                        destinationLat >= -90 &&
                        destinationLat <= 90 &&
                        destinationLng >= -180 &&
                        destinationLng <= 180;

                    if (!validOrigin || !validDestination) {
                        return;
                    }

                    const originCoordinates = [
                        originLat,
                        originLng
                    ];

                    const destinationCoordinates = [
                        destinationLat,
                        destinationLng
                    ];

                    allCoordinates.push(
                        originCoordinates,
                        destinationCoordinates
                    );

                    // Garis hijau untuk setiap segmen perjalanan.
                    const plannedLine = L.polyline(
                        [
                            originCoordinates,
                            destinationCoordinates
                        ],
                        {
                            color: '#16a34a',
                            weight: 5,
                            opacity: 0.9,
                            lineCap: 'round',
                            lineJoin: 'round'
                        }
                    ).addTo(map);

                    plannedLine.bindPopup(`
                        <div style="min-width: 200px;">
                            <strong style="color: #15803d;">
                                Segmen ${escapeHtml(route.sequence)}
                            </strong>

                            <p style="margin: 7px 0;">
                                <strong>Asal:</strong><br>
                                ${escapeHtml(route.origin.name)}<br>
                                ${escapeHtml(route.origin.city)}, ${escapeHtml(route.origin.country)}
                            </p>

                            <p style="margin: 7px 0;">
                                <strong>Tujuan:</strong><br>
                                ${escapeHtml(route.destination.name)}<br>
                                ${escapeHtml(route.destination.city)}, ${escapeHtml(route.destination.country)}
                            </p>

                            <hr style="margin: 7px 0;">

                            <p style="margin: 3px 0;">
                                <strong>Transportasi:</strong>
                                ${escapeHtml(route.transport_mode)}
                            </p>

                            <p style="margin: 3px 0;">
                                <strong>Status:</strong>
                                ${escapeHtml(route.status)}
                            </p>
                        </div>
                    `);

                    // Marker lokasi asal.
                    L.circleMarker(originCoordinates, {
                        radius: 7,
                        color: '#15803d',
                        weight: 2,
                        fillColor: '#22c55e',
                        fillOpacity: 1
                    }).addTo(map).bindPopup(`
                        <strong>Asal Segmen ${escapeHtml(route.sequence)}</strong>
                        <p style="margin: 5px 0;">
                            ${escapeHtml(route.origin.name)}
                        </p>
                        <p style="margin: 3px 0;">
                            ${escapeHtml(route.origin.city)}, ${escapeHtml(route.origin.country)}
                        </p>
                    `);

                    // Marker lokasi tujuan.
                    L.circleMarker(destinationCoordinates, {
                        radius: 7,
                        color: '#15803d',
                        weight: 2,
                        fillColor: '#22c55e',
                        fillOpacity: 1
                    }).addTo(map).bindPopup(`
                        <strong>Tujuan Segmen ${escapeHtml(route.sequence)}</strong>
                        <p style="margin: 5px 0;">
                            ${escapeHtml(route.destination.name)}
                        </p>
                        <p style="margin: 3px 0;">
                            ${escapeHtml(route.destination.city)}, ${escapeHtml(route.destination.country)}
                        </p>
                    `);
                });

                /*
                 * BAGIAN 2:
                 * MENAMPILKAN LOKASI TRACKING YANG SUDAH TERCATAT.
                 */

                const trackingCoordinates = [];

                trackingPoints.forEach(function (point) {

                    const latitude = Number(point.latitude);
                    const longitude = Number(point.longitude);

                    if (
                        !Number.isFinite(latitude) ||
                        !Number.isFinite(longitude) ||
                        latitude < -90 ||
                        latitude > 90 ||
                        longitude < -180 ||
                        longitude > 180
                    ) {
                        return;
                    }

                    const coordinates = [
                        latitude,
                        longitude
                    ];

                    trackingCoordinates.push(coordinates);
                    allCoordinates.push(coordinates);

                    // Marker biru untuk lokasi tracking.
                    L.circleMarker(coordinates, {
                        radius: 6,
                        color: '#0369a1',
                        weight: 2,
                        fillColor: '#0ea5e9',
                        fillOpacity: 1
                    }).addTo(map).bindPopup(`
                        <div style="min-width: 190px;">
                            <strong>${escapeHtml(point.name)}</strong>

                            <p style="margin: 5px 0;">
                                ${escapeHtml(point.city)}, ${escapeHtml(point.country)}
                            </p>

                            <hr style="margin: 7px 0;">

                            <p style="margin: 3px 0;">
                                <strong>Aktivitas:</strong>
                                ${escapeHtml(point.event_name)}
                            </p>

                            <p style="margin: 3px 0;">
                                <strong>Status:</strong>
                                ${escapeHtml(point.status)}
                            </p>

                            <p style="margin: 3px 0;">
                                <strong>Waktu:</strong>
                                ${escapeHtml(point.event_time)}
                            </p>
                        </div>
                    `);
                });

                // Garis biru putus-putus untuk urutan aktivitas tracking.
                if (trackingCoordinates.length > 1) {

                    L.polyline(trackingCoordinates, {
                        color: '#0ea5e9',
                        weight: 4,
                        opacity: 0.85,
                        dashArray: '8, 8',
                        lineCap: 'round'
                    }).addTo(map);
                }

                /*
                 * BAGIAN 3:
                 * MENYESUAIKAN ZOOM PETA.
                 */

                if (allCoordinates.length > 1) {

                    const bounds = L.latLngBounds(allCoordinates);

                    map.fitBounds(bounds, {
                        padding: [40, 40],
                        maxZoom: 10
                    });

                } else if (allCoordinates.length === 1) {

                    map.setView(allCoordinates[0], 10);

                } else {

                    map.setView([20, 10], 2);

                }

                // Memperbaiki ukuran peta setelah ditampilkan.
                setTimeout(function () {
                    map.invalidateSize();
                }, 200);
            }

            // Mendukung halaman yang script-nya dijalankan sebelum
            // maupun setelah DOM selesai dimuat.
            if (document.readyState === 'loading') {
                document.addEventListener(
                    'DOMContentLoaded',
                    initializeShipmentTrackingMap
                );
            } else {
                initializeShipmentTrackingMap();
            }
        </script>

    @endif

</x-app-layout>
