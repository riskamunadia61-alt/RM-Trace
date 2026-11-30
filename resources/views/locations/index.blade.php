
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Location Management
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola lokasi asal, tujuan, gudang, pelabuhan, dan bandara.
                </p>
            </div>

            <a href="{{ route('locations.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white font-semibold text-sm shadow-md transition">
                <span>＋</span>
                Add Location
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="w-full max-w-none px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Success Message -->
            @if (session('success'))
                <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Message -->
            @if (session('error'))
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-sky-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Total Locations</p>
                            <h3 class="text-3xl font-bold text-slate-800 mt-2">
                                {{ $locations->total() }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-sky-100 flex items-center justify-center text-2xl">
                            📍
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-sky-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Current Page</p>
                            <h3 class="text-3xl font-bold text-green-600 mt-2">
                                {{ $locations->count() }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center text-2xl">
                            🌍
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-sky-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Pagination</p>
                            <h3 class="text-3xl font-bold text-sky-600 mt-2">
                                {{ $locations->lastPage() }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-sky-100 flex items-center justify-center text-2xl">
                            📊
                        </div>
                    </div>
                </div>

            </div>

            <!-- Locations Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-sky-100 overflow-hidden">

                <div class="p-6 border-b border-sky-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            Location List
                        </h3>

                        <p class="text-sm text-slate-500 mt-1">
                            Daftar lokasi yang tersimpan di database RM Trace.
                        </p>
                    </div>

                    <span class="text-sm text-slate-500">
                        Total: {{ $locations->total() }} lokasi
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">

                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                    Location
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                    City & Country
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                    Type
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                    Coordinates
                                </th>

                                <th class="px-6 py-4 text-center text-xs font-bold text-slate-500 uppercase">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-slate-100">

                            @forelse ($locations as $location)

                                <tr class="hover:bg-sky-50/50 transition">

                                    <!-- Location -->
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-800">
                                            {{ $location->name }}
                                        </div>

                                        <div class="text-xs text-slate-400 mt-1">
                                            ID: #{{ $location->id }}
                                        </div>
                                    </td>

                                    <!-- City & Country -->
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-slate-700">
                                            {{ $location->city }}
                                        </div>

                                        <div class="text-xs text-slate-400 mt-1">
                                            {{ $location->country }}
                                        </div>
                                    </td>

                                    <!-- Location Type -->
                                    <td class="px-6 py-4">

                                        @php
                                            $type = strtolower(trim($location->location_type ?? ''));

                                            // Kompatibilitas data lama.
                                            if ($type === 'sea port') {
                                                $type = 'seaport';
                                            }

                                            $typeLabels = [
                                                'airport' => 'Airport',
                                                'seaport' => 'Seaport',
                                                'warehouse' => 'Warehouse',
                                                'distribution_center' => 'Distribution Center',
                                                'terminal' => 'Terminal',
                                                'other' => 'Other',
                                            ];

                                            $typeColors = [
                                                'airport' => 'bg-sky-100 text-sky-700',
                                                'seaport' => 'bg-blue-100 text-blue-700',
                                                'warehouse' => 'bg-green-100 text-green-700',
                                                'distribution_center' => 'bg-violet-100 text-violet-700',
                                                'terminal' => 'bg-amber-100 text-amber-700',
                                                'other' => 'bg-slate-100 text-slate-600',
                                            ];

                                            $typeLabel = $typeLabels[$type] ?? 'Other';
                                            $typeColor = $typeColors[$type] ?? 'bg-slate-100 text-slate-600';
                                        @endphp

                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $typeColor }}">
                                            {{ $typeLabel }}
                                        </span>

                                    </td>

                                    <!-- Coordinates -->
                                    <td class="px-6 py-4">
                                        @if ($location->latitude !== null && $location->longitude !== null)

                                            <div class="text-xs text-slate-600">
                                                {{ $location->latitude }},
                                                {{ $location->longitude }}
                                            </div>

                                        @else

                                            <span class="text-xs text-slate-400">
                                                Not available
                                            </span>

                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">

                                            <a href="{{ route('locations.show', $location) }}"
                                               class="px-3 py-2 rounded-lg bg-sky-100 text-sky-700 hover:bg-sky-200 text-xs font-semibold transition">
                                                Detail
                                            </a>

                                            <a href="{{ route('locations.edit', $location) }}"
                                               class="px-3 py-2 rounded-lg bg-green-100 text-green-700 hover:bg-green-200 text-xs font-semibold transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('locations.destroy', $location) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus lokasi ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="px-3 py-2 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 text-xs font-semibold transition">
                                                    Delete
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">

                                        <div class="text-5xl mb-4">
                                            📍
                                        </div>

                                        <h4 class="text-lg font-bold text-slate-700">
                                            No Locations Found
                                        </h4>

                                        <p class="text-sm text-slate-400 mt-2">
                                            Belum ada data lokasi. Silakan tambahkan lokasi pertama.
                                        </p>

                                        <a href="{{ route('locations.create') }}"
                                           class="inline-flex mt-5 px-5 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white text-sm font-semibold transition">
                                            Add First Location
                                        </a>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

                <!-- Pagination -->
                @if ($locations->hasPages())
                    <div class="p-5 border-t border-slate-100">
                        {{ $locations->links() }}
                    </div>
                @endif

            </div>

        </div>
    </div>

</x-app-layout>
