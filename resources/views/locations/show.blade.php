
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Location Details
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Informasi lengkap lokasi dalam sistem RM Trace.
                </p>
            </div>

            <a href="{{ route('locations.index') }}"
               class="px-5 py-3 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-semibold transition">
                ← Back to Locations
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <!-- Konten menggunakan seluruh lebar layar -->
        <div class="w-full max-w-none px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Location Header -->
            <div class="bg-gradient-to-r from-green-600 to-sky-500 rounded-2xl p-6 sm:p-8 text-white shadow-lg">
                <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                    <div class="w-16 h-16 rounded-2xl bg-white/20 flex items-center justify-center text-4xl">
                        📍
                    </div>

                    <div>
                        <p class="text-sm text-white/80">
                            Location Information
                        </p>

                        <h3 class="text-2xl sm:text-3xl font-bold mt-1">
                            {{ $location->name }}
                        </h3>

                        <p class="text-sm text-white/90 mt-2">
                            {{ $location->city }}, {{ $location->country }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-sky-100">
                    <p class="text-sm text-slate-500">
                        Origin Shipments
                    </p>

                    <h3 class="text-3xl font-bold text-green-600 mt-2">
                        {{ $location->origin_shipments_count }}
                    </h3>

                    <p class="text-xs text-slate-400 mt-2">
                        Jumlah pengiriman yang berasal dari lokasi ini.
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-sky-100">
                    <p class="text-sm text-slate-500">
                        Destination Shipments
                    </p>

                    <h3 class="text-3xl font-bold text-sky-600 mt-2">
                        {{ $location->destination_shipments_count }}
                    </h3>

                    <p class="text-xs text-slate-400 mt-2">
                        Jumlah pengiriman yang menuju lokasi ini.
                    </p>
                </div>

            </div>

            <!-- General Information -->
            <div class="bg-white rounded-2xl shadow-sm border border-sky-100 overflow-hidden">

                <div class="p-6 border-b border-slate-100">
                    <h3 class="text-lg font-bold text-slate-800">
                        General Information
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Detail informasi lokasi yang tersimpan di database.
                    </p>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-400">
                            Location ID
                        </p>
                        <p class="text-sm font-semibold text-slate-800 mt-2">
                            #{{ $location->id }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-400">
                            Location Name
                        </p>
                        <p class="text-sm font-semibold text-slate-800 mt-2">
                            {{ $location->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-400">
                            City
                        </p>
                        <p class="text-sm font-semibold text-slate-800 mt-2">
                            {{ $location->city }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-400">
                            Country
                        </p>
                        <p class="text-sm font-semibold text-slate-800 mt-2">
                            {{ $location->country }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-400">
                            Location Type
                        </p>
                        <span class="inline-flex mt-2 px-3 py-1 rounded-full bg-sky-100 text-sky-700 text-xs font-semibold">
                            {{ $location->location_type ?: 'Other' }}
                        </span>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-400">
                            Coordinates
                        </p>
                        <p class="text-sm font-semibold text-slate-800 mt-2">
                            @if ($location->latitude !== null && $location->longitude !== null)
                                {{ $location->latitude }}, {{ $location->longitude }}
                            @else
                                <span class="text-slate-400">Not available</span>
                            @endif
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-xs font-semibold uppercase text-slate-400">
                            Full Address
                        </p>
                        <p class="text-sm text-slate-700 mt-2">
                            {{ $location->address ?: 'No address provided.' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-400">
                            Created At
                        </p>
                        <p class="text-sm text-slate-700 mt-2">
                            {{ $location->created_at?->format('d M Y, H:i') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase text-slate-400">
                            Last Updated
                        </p>
                        <p class="text-sm text-slate-700 mt-2">
                            {{ $location->updated_at?->format('d M Y, H:i') ?? '-' }}
                        </p>
                    </div>

                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row justify-end gap-3">

                <a href="{{ route('locations.index') }}"
                   class="px-5 py-3 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-semibold text-center transition">
                    Back
                </a>

                <a href="{{ route('locations.edit', $location) }}"
                   class="px-5 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white text-sm font-semibold text-center shadow-md transition">
                    Edit Location
                </a>

            </div>

        </div>
    </div>

</x-app-layout>
