
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Detail Audit Log
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Informasi lengkap aktivitas yang tercatat di RM Trace.
                </p>
            </div>

            <a href="{{ route('audit-logs.index') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2
                      rounded-xl border border-slate-200 bg-white
                      text-sm font-semibold text-slate-600
                      hover:bg-slate-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Audit Log
            </a>
        </div>
    </x-slot>

    <div class="w-full px-4 sm:px-6 lg:px-8 py-6 space-y-6">

        @php
            $actionStyles = [
                'CREATE' => 'bg-emerald-100 text-emerald-700',
                'UPDATE' => 'bg-sky-100 text-sky-700',
                'DELETE' => 'bg-rose-100 text-rose-700',
                'STATUS_UPDATE' => 'bg-amber-100 text-amber-700',
            ];

            $actionLabels = [
                'CREATE' => 'Create',
                'UPDATE' => 'Update',
                'DELETE' => 'Delete',
                'STATUS_UPDATE' => 'Status Update',
            ];

            $actionClass = $actionStyles[$auditLog->action]
                ?? 'bg-slate-100 text-slate-600';

            $oldValues = $auditLog->old_values ?? [];
            $newValues = $auditLog->new_values ?? [];

            $formatValue = function ($value) {
                if (is_array($value) || is_object($value)) {
                    return json_encode(
                        $value,
                        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
                    );
                }

                if (is_bool($value)) {
                    return $value ? 'Ya' : 'Tidak';
                }

                return $value === null || $value === ''
                    ? '-'
                    : (string) $value;
            };

            $fieldLabels = [
                'id' => 'ID',
                'tracking_number' => 'Nomor Tracking',
                'shipment_name' => 'Nama Shipment',
                'customer_id' => 'Customer',
                'carrier_id' => 'Carrier',
                'scenario_id' => 'Scenario',
                'status' => 'Status',
                'sender_name' => 'Nama Pengirim',
                'sender_phone' => 'Telepon Pengirim',
                'sender_address' => 'Alamat Pengirim',
                'sender_city' => 'Kota Pengirim',
                'sender_country' => 'Negara Pengirim',
                'recipient_name' => 'Nama Penerima',
                'recipient_phone' => 'Telepon Penerima',
                'recipient_address' => 'Alamat Penerima',
                'recipient_city' => 'Kota Penerima',
                'recipient_country' => 'Negara Penerima',
                'origin' => 'Asal',
                'destination' => 'Tujuan',
                'cargo_type' => 'Jenis Kargo',
                'weight' => 'Berat',
                'volume' => 'Volume',
                'expected_departure' => 'Jadwal Keberangkatan',
                'estimated_delivery' => 'Estimasi Pengiriman',
                'actual_delivery' => 'Pengiriman Aktual',
                'description' => 'Deskripsi',
            ];
        @endphp

        {{-- RINGKASAN AKTIVITAS --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="p-6 border-b border-slate-100">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                    <div>
                        <p class="text-sm text-slate-500 font-medium">
                            Aktivitas #{{ $auditLog->id }}
                        </p>

                        <h3 class="text-xl font-bold text-slate-800 mt-1">
                            {{ $auditLog->description ?? 'Aktivitas Sistem' }}
                        </h3>

                        <p class="text-sm text-slate-400 mt-2">
                            {{ $auditLog->created_at?->format('d F Y, H:i:s') }}
                        </p>
                    </div>

                    <span class="inline-flex w-fit px-4 py-2 rounded-full
                                 text-sm font-bold {{ $actionClass }}">
                        {{ $actionLabels[$auditLog->action] ?? $auditLog->action }}
                    </span>

                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5 p-6">

                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase">
                        Pengguna
                    </p>
                    <p class="text-sm font-bold text-slate-800 mt-2">
                        {{ $auditLog->user?->name ?? 'Pengguna Dihapus' }}
                    </p>
                    <p class="text-xs text-slate-500 mt-1">
                        {{ $auditLog->user?->email ?? 'Tidak tersedia' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase">
                        Tabel Data
                    </p>
                    <p class="text-sm font-bold text-slate-800 mt-2">
                        {{ ucfirst(str_replace('_', ' ', $auditLog->table_name)) }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase">
                        ID Data
                    </p>
                    <p class="text-sm font-bold text-slate-800 mt-2">
                        {{ $auditLog->record_id ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase">
                        Waktu Aktivitas
                    </p>
                    <p class="text-sm font-bold text-slate-800 mt-2">
                        {{ $auditLog->created_at?->format('H:i:s') }}
                    </p>
                    <p class="text-xs text-slate-500 mt-1">
                        {{ $auditLog->created_at?->format('d M Y') }}
                    </p>
                </div>

            </div>
        </div>

        {{-- PERUBAHAN DATA --}}
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">

            {{-- DATA SEBELUM --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                <div class="px-5 py-4 border-b border-slate-100 bg-rose-50/60">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-rose-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-rose-600" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-800">
                                Data Sebelum Perubahan
                            </h3>
                            <p class="text-xs text-slate-500">
                                Kondisi data sebelumnya
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-5">

                    @if(count($oldValues) > 0)

                        <div class="space-y-4">
                            @foreach($oldValues as $key => $value)
                                <div class="border-b border-slate-100 pb-3 last:border-0">
                                    <p class="text-xs font-semibold text-slate-400 mb-1">
                                        {{ $fieldLabels[$key] ?? ucfirst(str_replace('_', ' ', $key)) }}
                                    </p>

                                    <p class="text-sm text-slate-700 break-words whitespace-pre-wrap">
                                        {{ $formatValue($value) }}
                                    </p>
                                </div>
                            @endforeach
                        </div>

                    @else

                        <div class="py-10 text-center">
                            <p class="text-sm text-slate-400">
                                Tidak ada data sebelumnya.
                            </p>
                        </div>

                    @endif

                </div>
            </div>

            {{-- DATA SESUDAH --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                <div class="px-5 py-4 border-b border-slate-100 bg-emerald-50/60">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-800">
                                Data Sesudah Perubahan
                            </h3>
                            <p class="text-xs text-slate-500">
                                Kondisi data setelah aktivitas
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-5">

                    @if(count($newValues) > 0)

                        <div class="space-y-4">
                            @foreach($newValues as $key => $value)
                                <div class="border-b border-slate-100 pb-3 last:border-0">
                                    <p class="text-xs font-semibold text-slate-400 mb-1">
                                        {{ $fieldLabels[$key] ?? ucfirst(str_replace('_', ' ', $key)) }}
                                    </p>

                                    <p class="text-sm text-slate-700 break-words whitespace-pre-wrap">
                                        {{ $formatValue($value) }}
                                    </p>
                                </div>
                            @endforeach
                        </div>

                    @else

                        <div class="py-10 text-center">
                            <p class="text-sm text-slate-400">
                                Tidak ada data sesudah perubahan.
                            </p>
                        </div>

                    @endif

                </div>
            </div>

        </div>

        {{-- INFORMASI TEKNIS --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="px-5 py-4 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-800">
                    Informasi Teknis
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    Informasi perangkat dan koneksi saat aktivitas dilakukan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 p-5">

                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase">
                        IP Address
                    </p>
                    <p class="text-sm font-medium text-slate-700 mt-2 break-all">
                        {{ $auditLog->ip_address ?? 'Tidak tersedia' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase">
                        User Agent
                    </p>
                    <p class="text-sm font-medium text-slate-700 mt-2 break-all">
                        {{ $auditLog->user_agent ?? 'Tidak tersedia' }}
                    </p>
                </div>

            </div>
        </div>

        {{-- TOMBOL KEMBALI --}}
        <div class="flex justify-end">
            <a href="{{ route('audit-logs.index') }}"
               class="inline-flex items-center gap-2 px-5 py-3 rounded-xl
                      bg-gradient-to-r from-emerald-600 to-sky-600
                      text-white text-sm font-bold shadow-sm
                      hover:from-emerald-700 hover:to-sky-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Audit Log
            </a>
        </div>

    </div>

</x-app-layout>
