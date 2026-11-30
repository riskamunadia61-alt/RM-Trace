
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Detail Pengiriman
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Pantau perjalanan shipment kamu melalui RM Trace.
                </p>
            </div>

            <a href="{{ route('notifications.index') }}"
               class="inline-flex items-center justify-center rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">
                Kembali ke Notifikasi
            </a>
        </div>
    </x-slot>

    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        {{-- HEADER TRACKING --}}
        <div class="rounded-2xl bg-gradient-to-r from-emerald-600 to-sky-500 p-6 sm:p-8 text-white shadow-lg">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div>
                    <p class="text-sm text-white/80 font-medium">
                        NOMOR TRACKING
                    </p>

                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-wide mt-2">
                        {{ $shipment->tracking_number }}
                    </h1>

                    <p class="text-white/80 mt-3">
                        {{ $shipment->shipment_name }}
                    </p>
                </div>

                <div>
                    <span class="inline-flex rounded-full bg-white/20 px-5 py-3 text-sm font-bold text-white">
                        {{ str_replace('_', ' ', $shipment->status) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- INFORMASI KETERLAMBATAN --}}
        @if($delayInfo && ($delayInfo['is_delayed'] ?? false))
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                <div class="flex items-start gap-3">
                    <div class="text-2xl">⚠️</div>
                    <div>
                        <h3 class="font-bold text-amber-800">
                            Pengiriman Mengalami Keterlambatan
                        </h3>
                        <p class="text-sm text-amber-700 mt-1">
                            Estimasi waktu pengiriman telah terlewati sekitar
                            {{ $delayInfo['hours'] }} jam.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- RINGKASAN PENGIRIMAN --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <p class="text-sm text-slate-500">Asal Pengiriman</p>
                <h3 class="text-lg font-bold text-slate-800 mt-2">
                    {{ $shipment->originLocation?->name ?? $shipment->origin ?? '-' }}
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    {{ $shipment->originLocation?->country ?? '' }}
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <p class="text-sm text-slate-500">Tujuan Pengiriman</p>
                <h3 class="text-lg font-bold text-slate-800 mt-2">
                    {{ $shipment->destinationLocation?->name ?? $shipment->destination ?? '-' }}
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    {{ $shipment->destinationLocation?->country ?? '' }}
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <p class="text-sm text-slate-500">Estimasi Tiba</p>
                <h3 class="text-lg font-bold text-slate-800 mt-2">
                    {{ $shipment->estimated_delivery
                        ? \Illuminate\Support\Carbon::parse($shipment->estimated_delivery)->format('d M Y, H:i')
                        : 'Belum tersedia' }}
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    Waktu estimasi pengiriman
                </p>
            </div>

        </div>

        {{-- INFORMASI PENGIRIM DAN PENERIMA --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800 mb-5">
                    Informasi Pengirim
                </h3>

                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-slate-500">Nama Pengirim</p>
                        <p class="font-semibold text-slate-800">
                            {{ $shipment->sender_name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Nomor Telepon</p>
                        <p class="font-semibold text-slate-800">
                            {{ $shipment->sender_phone ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Alamat</p>
                        <p class="font-semibold text-slate-800">
                            {{ $shipment->sender_address ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800 mb-5">
                    Informasi Penerima
                </h3>

                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-slate-500">Nama Penerima</p>
                        <p class="font-semibold text-slate-800">
                            {{ $shipment->recipient_name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Nomor Telepon</p>
                        <p class="font-semibold text-slate-800">
                            {{ $shipment->recipient_phone ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">Alamat</p>
                        <p class="font-semibold text-slate-800">
                            {{ $shipment->recipient_address ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- INFORMASI CARRIER --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h3 class="text-lg font-bold text-slate-800 mb-4">
                Informasi Transportasi
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <p class="text-sm text-slate-500">Carrier</p>
                    <p class="font-semibold text-slate-800 mt-1">
                        {{ $shipment->carrier?->name ?? 'Belum ditentukan' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Rute Pengiriman</p>
                    <p class="font-semibold text-slate-800 mt-1">
                        {{ $shipment->scenario?->route ?? 'Tidak tersedia' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- RIWAYAT TRACKING --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <div class="mb-7">
                <h3 class="text-xl font-bold text-slate-800">
                    Riwayat Perjalanan Shipment
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    Berikut adalah catatan perkembangan pengiriman barang kamu.
                </p>
            </div>

            @forelse($shipment->trackingEvents as $event)
                <div class="relative flex gap-4 pb-8 last:pb-0">

                    <div class="relative flex flex-col items-center">
                        <div class="w-4 h-4 rounded-full bg-emerald-500 ring-4 ring-emerald-100"></div>

                        @if(!$loop->last)
                            <div class="w-0.5 flex-1 bg-slate-200 mt-2"></div>
                        @endif
                    </div>

                    <div class="flex-1 -mt-1">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <h4 class="font-bold text-slate-800">
                                {{ $event->event_name }}
                            </h4>

                            <span class="text-xs text-slate-500">
                                {{ \Illuminate\Support\Carbon::parse($event->event_time)->format('d M Y, H:i') }}
                            </span>
                        </div>

                        <p class="text-sm text-emerald-700 font-semibold mt-1">
                            {{ str_replace('_', ' ', $event->status) }}
                        </p>

                        @if($event->location)
                            <p class="text-sm text-slate-600 mt-2">
                                <span class="font-medium">Lokasi:</span>
                                {{ $event->location->name }},
                                {{ $event->location->city }},
                                {{ $event->location->country }}
                            </p>
                        @endif

                        @if($event->description)
                            <p class="text-sm text-slate-500 mt-2">
                                {{ $event->description }}
                            </p>
                        @endif
                    </div>

                </div>
            @empty
                <div class="rounded-xl bg-slate-50 p-6 text-center">
                    <p class="text-slate-500">
                        Belum ada riwayat perjalanan shipment.
                    </p>
                </div>
            @endforelse
        </div>

        {{-- CATATAN PENGIRIMAN --}}
        @if($shipment->description)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800 mb-3">
                    Catatan Pengiriman
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ $shipment->description }}
                </p>
            </div>
        @endif

    </div>
</x-app-layout>
