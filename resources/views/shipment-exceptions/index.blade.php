
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Shipment Exceptions
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Monitor and manage shipment issues and operational delays.
                </p>
            </div>

            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                Exception Monitoring
            </div>
        </div>
    </x-slot>

    <div class="w-full max-w-none px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                <div class="flex items-center gap-2">
                    <span>✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4">
                <p class="font-semibold text-red-700 text-sm">
                    Please check the following errors:
                </p>
                <ul class="list-disc pl-5 mt-2 text-sm text-red-600 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- STATISTICS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Total Exceptions</p>
                    <span class="text-2xl">📋</span>
                </div>
                <p class="text-3xl font-bold text-slate-800 mt-3">
                    {{ $totalExceptions }}
                </p>
                <p class="text-xs text-slate-400 mt-2">All recorded exceptions</p>
            </div>

            <div class="bg-white rounded-2xl border border-red-100 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Open</p>
                    <span class="text-2xl">🔴</span>
                </div>
                <p class="text-3xl font-bold text-red-600 mt-3">
                    {{ $openExceptions }}
                </p>
                <p class="text-xs text-slate-400 mt-2">Awaiting action</p>
            </div>

            <div class="bg-white rounded-2xl border border-amber-100 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Investigating</p>
                    <span class="text-2xl">🔍</span>
                </div>
                <p class="text-3xl font-bold text-amber-600 mt-3">
                    {{ $investigatingExceptions }}
                </p>
                <p class="text-xs text-slate-400 mt-2">Currently being handled</p>
            </div>

            <div class="bg-white rounded-2xl border border-green-100 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Resolved</p>
                    <span class="text-2xl">✅</span>
                </div>
                <p class="text-3xl font-bold text-green-600 mt-3">
                    {{ $resolvedExceptions }}
                </p>
                <p class="text-xs text-slate-400 mt-2">Successfully resolved</p>
            </div>

        </div>

        {{-- SEVERITY SUMMARY --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            <div class="bg-gradient-to-r from-orange-50 to-white border border-orange-100 rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-orange-700">High Severity</p>
                        <p class="text-2xl font-bold text-orange-700 mt-2">
                            {{ $highExceptions }}
                        </p>
                    </div>
                    <span class="text-3xl">⚠️</span>
                </div>
            </div>

            <div class="bg-gradient-to-r from-rose-50 to-white border border-rose-100 rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-rose-700">Critical Severity</p>
                        <p class="text-2xl font-bold text-rose-700 mt-2">
                            {{ $criticalExceptions }}
                        </p>
                    </div>
                    <span class="text-3xl">🚨</span>
                </div>
            </div>

        </div>

        {{-- EXCEPTION RECORDS --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-5">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">
                        Exception Records
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Search, filter, and manage shipment exceptions.
                    </p>
                </div>

                {{-- ADD EXCEPTION BUTTON --}}
                <button
                    type="button"
                    onclick="document.getElementById('addExceptionForm').classList.toggle('hidden')"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white text-sm font-semibold shadow-sm transition">
                    <span class="text-lg">+</span>
                    Add Exception
                </button>
            </div>

            {{-- ADD EXCEPTION FORM --}}
            <div id="addExceptionForm"
                 class="{{ $errors->any() ? '' : 'hidden' }} mb-6 rounded-2xl border border-green-200 bg-green-50/50 p-5">

                <div class="flex items-center justify-between gap-3 mb-5">
                    <div>
                        <h4 class="text-base font-bold text-slate-800">
                            Create New Exception
                        </h4>
                        <p class="text-sm text-slate-500 mt-1">
                            Record a new issue related to a shipment.
                        </p>
                    </div>

                    <button
                        type="button"
                        onclick="document.getElementById('addExceptionForm').classList.add('hidden')"
                        class="text-slate-400 hover:text-slate-700 text-2xl leading-none"
                        aria-label="Close form">
                        &times;
                    </button>
                </div>

                @if($availableShipments->isEmpty())
                    <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-700">
                        No shipments are available. Please create a shipment first before recording an exception.
                    </div>
                @else

                    <form
                        method="POST"
                        action="{{ route('shipment-exceptions.store') }}"
                        class="space-y-5">

                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- SHIPMENT --}}
                            <div class="md:col-span-2">
                                <label for="shipment_id"
                                       class="block text-sm font-semibold text-slate-700 mb-2">
                                    Select Shipment <span class="text-red-500">*</span>
                                </label>

                                <select
                                    name="shipment_id"
                                    id="shipment_id"
                                    required
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500 text-sm">

                                    <option value="">Choose a shipment</option>

                                    @foreach($availableShipments as $shipment)
                                        <option
                                            value="{{ $shipment->id }}"
                                            @selected(old('shipment_id') == $shipment->id)>
                                            {{ $shipment->tracking_number }}
                                            — {{ $shipment->shipment_name }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('shipment_id')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- EXCEPTION TYPE --}}
                            <div>
                                <label for="exception_type"
                                       class="block text-sm font-semibold text-slate-700 mb-2">
                                    Exception Type <span class="text-red-500">*</span>
                                </label>

                                <select
                                    name="exception_type"
                                    id="exception_type"
                                    required
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500 text-sm">

                                    <option value="">Choose exception type</option>

                                    <option value="CUSTOMS_HOLD" @selected(old('exception_type') === 'CUSTOMS_HOLD')>
                                        Customs Hold
                                    </option>

                                    <option value="WEATHER_DELAY" @selected(old('exception_type') === 'WEATHER_DELAY')>
                                        Weather Delay
                                    </option>

                                    <option value="PORT_CONGESTION" @selected(old('exception_type') === 'PORT_CONGESTION')>
                                        Port Congestion
                                    </option>

                                    <option value="DAMAGED" @selected(old('exception_type') === 'DAMAGED')>
                                        Damaged Cargo
                                    </option>

                                    <option value="MISROUTED" @selected(old('exception_type') === 'MISROUTED')>
                                        Misrouted
                                    </option>

                                    <option value="DOCUMENTATION_ISSUE" @selected(old('exception_type') === 'DOCUMENTATION_ISSUE')>
                                        Documentation Issue
                                    </option>

                                </select>

                                @error('exception_type')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- SEVERITY --}}
                            <div>
                                <label for="severity"
                                       class="block text-sm font-semibold text-slate-700 mb-2">
                                    Severity <span class="text-red-500">*</span>
                                </label>

                                <select
                                    name="severity"
                                    id="severity"
                                    required
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500 text-sm">

                                    <option value="">Choose severity</option>

                                    <option value="LOW" @selected(old('severity') === 'LOW')>
                                        Low
                                    </option>

                                    <option value="MEDIUM" @selected(old('severity') === 'MEDIUM')>
                                        Medium
                                    </option>

                                    <option value="HIGH" @selected(old('severity') === 'HIGH')>
                                        High
                                    </option>

                                </select>

                                @error('severity')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- DESCRIPTION --}}
                            <div class="md:col-span-2">
                                <label for="description"
                                       class="block text-sm font-semibold text-slate-700 mb-2">
                                    Description <span class="text-red-500">*</span>
                                </label>

                                <textarea
                                    name="description"
                                    id="description"
                                    rows="4"
                                    maxlength="1000"
                                    required
                                    placeholder="Describe the shipment issue in detail..."
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500 text-sm">{{ old('description') }}</textarea>

                                <div class="flex justify-between mt-1">
                                    @error('description')
                                        <p class="text-xs text-red-600">{{ $message }}</p>
                                    @else
                                        <p class="text-xs text-slate-400">
                                            Maximum 1000 characters.
                                        </p>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        {{-- FORM ACTIONS --}}
                        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-green-100">

                            <button
                                type="button"
                                onclick="document.getElementById('addExceptionForm').classList.add('hidden')"
                                class="px-5 py-2.5 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm font-semibold transition">
                                Cancel
                            </button>

                            <button
                                type="submit"
                                class="px-5 py-2.5 rounded-xl bg-green-600 hover:bg-green-700 text-white text-sm font-semibold transition">
                                Save Exception
                            </button>

                        </div>

                    </form>

                @endif
            </div>

            {{-- FILTERS --}}
            <form method="GET"
                  action="{{ route('shipment-exceptions.index') }}"
                  class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-3">

                <div class="xl:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Search
                    </label>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Tracking number, shipment, customer..."
                        class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500 text-sm"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Exception Type
                    </label>
                    <select name="exception_type"
                            class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500 text-sm">
                        <option value="">All Types</option>
                        <option value="CUSTOMS_HOLD" @selected(request('exception_type') === 'CUSTOMS_HOLD')>Customs Hold</option>
                        <option value="WEATHER_DELAY" @selected(request('exception_type') === 'WEATHER_DELAY')>Weather Delay</option>
                        <option value="PORT_CONGESTION" @selected(request('exception_type') === 'PORT_CONGESTION')>Port Congestion</option>
                        <option value="DAMAGED" @selected(request('exception_type') === 'DAMAGED')>Damaged Cargo</option>
                        <option value="MISROUTED" @selected(request('exception_type') === 'MISROUTED')>Misrouted</option>
                        <option value="DOCUMENTATION_ISSUE" @selected(request('exception_type') === 'DOCUMENTATION_ISSUE')>Documentation Issue</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Severity
                    </label>
                    <select name="severity"
                            class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500 text-sm">
                        <option value="">All Severities</option>
                        <option value="LOW" @selected(request('severity') === 'LOW')>Low</option>
                        <option value="MEDIUM" @selected(request('severity') === 'MEDIUM')>Medium</option>
                        <option value="HIGH" @selected(request('severity') === 'HIGH')>High</option>
                        <option value="CRITICAL" @selected(request('severity') === 'CRITICAL')>Critical</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Status
                    </label>
                    <select name="status"
                            class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500 text-sm">
                        <option value="">All Statuses</option>
                        <option value="OPEN" @selected(request('status') === 'OPEN')>Open</option>
                        <option value="INVESTIGATING" @selected(request('status') === 'INVESTIGATING')>Investigating</option>
                        <option value="RESOLVED" @selected(request('status') === 'RESOLVED')>Resolved</option>
                    </select>
                </div>

                <div class="sm:col-span-2 xl:col-span-5 flex flex-wrap items-center gap-2 pt-1">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-green-600 hover:bg-green-700 text-white text-sm font-semibold transition">
                        Apply Filters
                    </button>

                    <a href="{{ route('shipment-exceptions.index') }}"
                       class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition">
                        Reset
                    </a>
                </div>

            </form>

        </div>

        {{-- EXCEPTION TABLE --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="font-bold text-slate-800">Exception List</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Showing {{ $exceptions->firstItem() ?? 0 }}–{{ $exceptions->lastItem() ?? 0 }}
                        of {{ $exceptions->total() }} records
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">

                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-4 text-left text-xs font-bold text-slate-500 uppercase whitespace-nowrap">
                                Shipment
                            </th>
                            <th class="px-5 py-4 text-left text-xs font-bold text-slate-500 uppercase whitespace-nowrap">
                                Exception
                            </th>
                            <th class="px-5 py-4 text-left text-xs font-bold text-slate-500 uppercase whitespace-nowrap">
                                Severity
                            </th>
                            <th class="px-5 py-4 text-left text-xs font-bold text-slate-500 uppercase whitespace-nowrap">
                                Status
                            </th>
                            <th class="px-5 py-4 text-left text-xs font-bold text-slate-500 uppercase whitespace-nowrap">
                                Reported At
                            </th>
                            <th class="px-5 py-4 text-left text-xs font-bold text-slate-500 uppercase whitespace-nowrap">
                                Resolved At
                            </th>
                            <th class="px-5 py-4 text-right text-xs font-bold text-slate-500 uppercase whitespace-nowrap">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($exceptions as $exception)

                            @php
                                $typeLabels = [
                                    'CUSTOMS_HOLD' => 'Customs Hold',
                                    'WEATHER_DELAY' => 'Weather Delay',
                                    'PORT_CONGESTION' => 'Port Congestion',
                                    'DAMAGED' => 'Damaged Cargo',
                                    'MISROUTED' => 'Misrouted',
                                    'DOCUMENTATION_ISSUE' => 'Documentation Issue',
                                ];

                                $severityClasses = [
                                    'LOW' => 'bg-slate-100 text-slate-700',
                                    'MEDIUM' => 'bg-yellow-100 text-yellow-700',
                                    'HIGH' => 'bg-orange-100 text-orange-700',
                                    'CRITICAL' => 'bg-rose-100 text-rose-700',
                                ];

                                $statusClasses = [
                                    'OPEN' => 'bg-red-100 text-red-700',
                                    'INVESTIGATING' => 'bg-amber-100 text-amber-700',
                                    'RESOLVED' => 'bg-green-100 text-green-700',
                                ];

                                $shipment = $exception->shipment;
                            @endphp

                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-5 py-4">
                                    @if($shipment)
                                        <p class="font-semibold text-slate-800 whitespace-nowrap">
                                            {{ $shipment->tracking_number }}
                                        </p>
                                        <p class="text-xs text-slate-500 mt-1">
                                            {{ $shipment->shipment_name }}
                                        </p>
                                        <p class="text-xs text-slate-400 mt-1">
                                            Customer:
                                            {{ $shipment->customer?->name ?? '—' }}
                                        </p>
                                    @else
                                        <span class="text-sm text-slate-400">Shipment unavailable</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 min-w-52">
                                    <p class="text-sm font-semibold text-slate-800">
                                        {{ $typeLabels[$exception->exception_type] ?? $exception->exception_type }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1 max-w-xs">
                                        {{ $exception->description }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ $severityClasses[$exception->severity] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ $exception->severity }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ $statusClasses[$exception->status] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ $exception->status }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-sm text-slate-600 whitespace-nowrap">
                                    {{ $exception->reported_at?->format('d M Y, H:i') ?? '—' }}
                                </td>

                                <td class="px-5 py-4 text-sm text-slate-600 whitespace-nowrap">
                                    {{ $exception->resolved_at?->format('d M Y, H:i') ?? '—' }}
                                </td>

                                <td class="px-5 py-4 text-right">
                                    @if($shipment)
                                        <a href="{{ route('shipments.show', $shipment->id) }}"
                                           class="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 text-xs font-semibold transition whitespace-nowrap">
                                            View Shipment
                                            <span>→</span>
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400">Unavailable</span>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-5 py-16 text-center">
                                    <div class="text-4xl mb-3">📭</div>
                                    <p class="font-semibold text-slate-700">
                                        No exceptions found
                                    </p>
                                    <p class="text-sm text-slate-500 mt-1">
                                        There are no records matching your search or filters.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($exceptions->hasPages())
                <div class="px-5 py-4 border-t border-slate-200">
                    {{ $exceptions->links() }}
                </div>
            @endif

        </div>

    </div>
</x-app-layout>
