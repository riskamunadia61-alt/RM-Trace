
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Shipment Management
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola dan pantau seluruh pengiriman RM Trace.
                </p>
            </div>

            <a href="{{ route('shipments.create') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl text-sm font-semibold shadow-sm transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Shipment
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="w-full px-4 sm:px-6 lg:px-8">

            {{-- Ringkasan Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">

                {{-- Total Shipment --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                Total Shipment
                            </p>
                            <h3 class="text-3xl font-bold text-slate-800 mt-2">
                                {{ $shipments->total() }}
                            </h3>
                            <p class="text-xs text-slate-400 mt-2">
                                Seluruh pengiriman terdaftar
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center">
                            <svg class="w-7 h-7 text-green-700" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Sedang Ditampilkan --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                Sedang Ditampilkan
                            </p>
                            <h3 class="text-3xl font-bold text-sky-600 mt-2">
                                {{ $shipments->count() }}
                            </h3>
                            <p class="text-xs text-slate-400 mt-2">
                                Shipment pada halaman ini
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-sky-100 flex items-center justify-center">
                            <svg class="w-7 h-7 text-sky-700" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2"
                                    d="M5 8h14M5 12h14M5 16h14"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Halaman --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                Halaman
                            </p>
                            <h3 class="text-3xl font-bold text-violet-600 mt-2">
                                {{ $shipments->currentPage() }}
                            </h3>
                            <p class="text-xs text-slate-400 mt-2">
                                Dari {{ $shipments->lastPage() }} halaman
                            </p>
                        </div>

                        <div class="w-14 h-14 rounded-2xl bg-violet-100 flex items-center justify-center">
                            <svg class="w-7 h-7 text-violet-700" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h7"/>
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Tabel Shipment --}}
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-100">

                {{-- Header Tabel --}}
                <div class="p-6 sm:p-8 border-b border-slate-100">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">
                                Daftar Pengiriman
                            </h3>
                            <p class="text-sm text-slate-500 mt-1">
                                Informasi seluruh shipment yang terdaftar di RM Trace.
                            </p>
                        </div>

                        <div class="inline-flex items-center gap-2 text-sm text-slate-500">
                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                            Data Pengiriman
                        </div>
                    </div>
                </div>

                {{-- Isi Tabel --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">

                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                                    Tracking Number
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">
                                    Shipment
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">
                                    Rute
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">
                                    Carrier
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">
                                    Scenario
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-slate-100">

                            @forelse ($shipments as $shipment)
                                <tr class="hover:bg-slate-50 transition">

                                    <td class="px-6 py-5 text-sm font-bold text-sky-700 whitespace-nowrap">
                                        {{ $shipment->tracking_number }}
                                    </td>

                                    <td class="px-6 py-5 text-sm font-semibold text-slate-800">
                                        {{ $shipment->shipment_name }}
                                    </td>

                                    <td class="px-6 py-5 text-sm text-slate-600 whitespace-nowrap">
                                        {{ $shipment->origin }}
                                        <span class="text-sky-500 font-bold mx-1">→</span>
                                        {{ $shipment->destination }}
                                    </td>

                                    <td class="px-6 py-5 text-sm text-slate-600">
                                        {{ $shipment->carrier?->name ?? 'Belum ditentukan' }}
                                    </td>

                                    <td class="px-6 py-5 text-sm text-slate-600">
                                        <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
                                            {{ $shipment->scenario?->code ?? '-' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center px-3 py-1.5 text-xs font-bold rounded-full bg-sky-100 text-sky-700">
                                            {{ str_replace('_', ' ', $shipment->status) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-5 text-sm whitespace-nowrap">
                                        <a href="{{ route('shipments.show', $shipment->id) }}"
                                            class="inline-flex items-center gap-1 text-sky-600 hover:text-sky-800 font-bold transition">
                                            Detail
                                            <svg class="w-4 h-4" fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-16 text-center">

                                        <div class="flex flex-col items-center justify-center">
                                            <div class="w-20 h-20 rounded-full bg-slate-100 flex items-center justify-center mb-5">
                                                <svg class="w-10 h-10 text-slate-400"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                </svg>
                                            </div>

                                            <h4 class="text-base font-bold text-slate-700">
                                                Belum Ada Data Shipment
                                            </h4>

                                            <p class="text-sm text-slate-400 mt-2">
                                                Belum ada pengiriman yang terdaftar di sistem.
                                            </p>

                                            <a href="{{ route('shipments.create') }}"
                                                class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-semibold transition">
                                                <span>+</span>
                                                Tambah Shipment Pertama
                                            </a>
                                        </div>

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="p-6 sm:p-8 border-t border-slate-100">
                    {{ $shipments->links() }}
                </div>

            </div>

            {{-- Footer Informasi --}}
            <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-slate-400">
                <p>
                    RM Trace — Shipment Management System
                </p>
                <p>
                    Monitoring dan pengelolaan pengiriman.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
