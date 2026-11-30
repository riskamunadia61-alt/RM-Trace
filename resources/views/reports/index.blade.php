
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Reports & Analytics
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Analisis performa dan laporan operasional RM Trace
                </p>
            </div>

            <div class="flex items-center gap-2">
                <span class="px-3 py-2 rounded-lg bg-green-50 text-green-700 text-xs font-semibold">
                    Operational Reports
                </span>
                <span class="text-xs text-slate-400">
                    {{ now()->format('d M Y') }}
                </span>
            </div>
        </div>
    </x-slot>

    {{-- AREA LAPORAN --}}
    <div class="w-full px-4 sm:px-6 lg:px-8 py-7 space-y-7">

        {{-- HEADER KHUSUS CETAK LAMA --}}
        <div class="print-only-header hidden">
            <h1 class="text-2xl font-bold text-slate-900">RM Trace</h1>
            <h2 class="text-lg font-semibold text-slate-700 mt-1">
                Reports & Analytics
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Logistics Performance Report
            </p>
            <p class="text-xs text-slate-500 mt-2">
                Tanggal laporan: {{ now()->format('d F Y H:i') }}
            </p>
            <hr class="my-4 border-slate-300">
        </div>

        {{-- TOMBOL PRINT DAN PDF --}}
        <div class="no-print flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="text-sm font-semibold text-slate-700">
                    Report Actions
                </h3>
                <p class="text-xs text-slate-500 mt-1">
                    Cetak laporan atau simpan dalam format PDF.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button
                    type="button"
                    onclick="printReport()"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white text-sm font-semibold shadow-sm transition">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5h-2M6 14h12v8H6z"/>
                    </svg>

                    Print Report
                </button>

                <button
                    type="button"
                    onclick="saveReportAsPDF()"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold shadow-sm transition">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v12m0 0l-4-4m4 4l4-4M5 17v4h14v-4"/>
                    </svg>

                    Save as PDF
                </button>
            </div>
        </div>

        {{-- AREA YANG AKAN DICETAK --}}
        <div id="report-print-area" class="space-y-7">

            {{-- ================================================= --}}
            {{-- NOTA KHUSUS CETAK --}}
            {{-- ================================================= --}}

            <div id="print-receipt" class="print-only-receipt">

                <div class="text-center border-b-2 border-dashed border-slate-400 pb-4 mb-4">
                    <h1 class="text-2xl font-extrabold tracking-wide text-green-700">
                        RM TRACE
                    </h1>

                    <p class="text-xs font-bold tracking-widest mt-1">
                        LOGISTICS MANAGEMENT
                    </p>

                    <p class="text-xs mt-2">
                        OPERATIONAL REPORT RECEIPT
                    </p>
                </div>

                <div class="text-xs space-y-2 mb-4">
                    <div class="flex justify-between gap-2">
                        <span>Tanggal laporan</span>
                        <strong>{{ now()->format('d/m/Y') }}</strong>
                    </div>

                    <div class="flex justify-between gap-2">
                        <span>Waktu cetak</span>
                        <strong>{{ now()->format('H:i') }}</strong>
                    </div>

                    <div class="flex justify-between gap-2">
                        <span>Dicetak oleh</span>
                        <strong>{{ auth()->user()?->name ?? 'Administrator' }}</strong>
                    </div>
                </div>

                {{-- SHIPMENT SUMMARY --}}
                <div class="border-b border-dashed border-slate-400 pb-3 mb-3">
                    <h2 class="text-sm font-extrabold text-center mb-3">
                        SHIPMENT SUMMARY
                    </h2>

                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span>Total Shipments</span>
                            <strong>{{ number_format($totalShipments) }}</strong>
                        </div>

                        <div class="flex justify-between">
                            <span>Delivered</span>
                            <strong>{{ number_format($deliveredShipments) }}</strong>
                        </div>

                        <div class="flex justify-between">
                            <span>In Transit</span>
                            <strong>{{ number_format($inTransitShipments) }}</strong>
                        </div>

                        <div class="flex justify-between">
                            <span>Overdue</span>
                            <strong>{{ number_format($overdueShipments) }}</strong>
                        </div>
                    </div>
                </div>

                {{-- DELIVERY PERFORMANCE --}}
                <div class="border-b border-dashed border-slate-400 pb-3 mb-3">
                    <h2 class="text-sm font-extrabold text-center mb-3">
                        DELIVERY PERFORMANCE
                    </h2>

                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span>Evaluated Deliveries</span>
                            <strong>{{ number_format($totalEvaluableDeliveries) }}</strong>
                        </div>

                        <div class="flex justify-between">
                            <span>On-Time Deliveries</span>
                            <strong>{{ number_format($onTimeDeliveries) }}</strong>
                        </div>

                        <div class="flex justify-between">
                            <span>Late Deliveries</span>
                            <strong>{{ number_format($lateDeliveries) }}</strong>
                        </div>

                        <div class="flex justify-between items-center mt-3 pt-2 border-t border-slate-200">
                            <span class="font-bold">ON-TIME RATE</span>
                            <strong class="text-lg text-green-700">
                                {{ number_format($onTimeDeliveryRate, 2) }}%
                            </strong>
                        </div>

                        <div class="flex justify-between">
                            <span>Late Rate</span>
                            <strong class="text-red-600">
                                {{ number_format($lateDeliveryRate, 2) }}%
                            </strong>
                        </div>
                    </div>
                </div>

                {{-- EXCEPTION SUMMARY --}}
                <div class="border-b border-dashed border-slate-400 pb-3 mb-3">
                    <h2 class="text-sm font-extrabold text-center mb-3">
                        EXCEPTION SUMMARY
                    </h2>

                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span>Total Exceptions</span>
                            <strong>{{ number_format($totalExceptions) }}</strong>
                        </div>

                        <div class="flex justify-between">
                            <span>Open</span>
                            <strong>{{ number_format($openExceptions) }}</strong>
                        </div>

                        <div class="flex justify-between">
                            <span>Investigating</span>
                            <strong>{{ number_format($investigatingExceptions) }}</strong>
                        </div>

                        <div class="flex justify-between">
                            <span>Resolved</span>
                            <strong>{{ number_format($resolvedExceptions) }}</strong>
                        </div>

                        <div class="flex justify-between">
                            <span>Critical</span>
                            <strong>{{ number_format($criticalExceptions) }}</strong>
                        </div>

                        <div class="flex justify-between">
                            <span>High Severity</span>
                            <strong>{{ number_format($highExceptions) }}</strong>
                        </div>
                    </div>

                    @php
                        $receiptExceptionTotal = $exceptionAnalysis->sum('total');
                    @endphp

                    @if($exceptionAnalysis->isNotEmpty())
                        <div class="mt-4 pt-3 border-t border-slate-200">
                            <p class="font-bold text-xs mb-2">
                                Exception by Type
                            </p>

                            @foreach($exceptionAnalysis as $exception)
                                @php
                                    $exceptionPercentage = $receiptExceptionTotal > 0
                                        ? ($exception->total / $receiptExceptionTotal) * 100
                                        : 0;
                                @endphp

                                <div class="flex justify-between gap-2 text-xs mb-2">
                                    <span>
                                        {{ str_replace('_', ' ', $exception->exception_type) }}
                                    </span>

                                    <strong class="whitespace-nowrap">
                                        {{ number_format($exceptionPercentage, 1) }}%
                                    </strong>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- CARRIER PERFORMANCE --}}
                <div class="border-b border-dashed border-slate-400 pb-3 mb-4">
                    <h2 class="text-sm font-extrabold text-center mb-3">
                        CARRIER PERFORMANCE
                    </h2>

                    @forelse($carrierPerformance as $carrier)
                        <div class="mb-3 text-xs">
                            <p class="font-bold">
                                {{ $carrier->name }}
                            </p>

                            <div class="flex justify-between mt-1">
                                <span>Total Shipments</span>
                                <strong>{{ number_format($carrier->total_shipments) }}</strong>
                            </div>

                            <div class="flex justify-between">
                                <span>Delivered</span>
                                <strong>{{ number_format($carrier->delivered_shipments) }}</strong>
                            </div>

                            <div class="flex justify-between">
                                <span>On-Time Rate</span>
                                <strong>{{ number_format($carrier->on_time_rate, 2) }}%</strong>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-center text-slate-500">
                            Belum ada data carrier.
                        </p>
                    @endforelse
                </div>

                {{-- RECEIPT FOOTER --}}
                <div class="text-center pt-2">
                    <p class="text-xs font-bold">
                        THANK YOU
                    </p>

                    <p class="text-[10px] mt-2 leading-relaxed">
                        Laporan ini dibuat secara otomatis oleh sistem RM Trace
                        berdasarkan data operasional yang tersimpan.
                    </p>

                    <p class="text-[10px] text-slate-500 mt-3">
                        *** END OF REPORT ***
                    </p>
                </div>

            </div>

            {{-- ================================================= --}}
            {{-- TAMPILAN ANALYTICS NORMAL --}}
            {{-- ================================================= --}}

            {{-- INTRODUCTION --}}
            <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-green-700 via-green-600 to-sky-600 p-6 sm:p-8 shadow-lg print-introduction">

                <div class="relative z-10 max-w-3xl">
                    <p class="text-green-100 text-sm font-semibold uppercase tracking-wider">
                        RM Trace Analytics Center
                    </p>

                    <h1 class="text-2xl sm:text-3xl font-bold text-white mt-2">
                        Logistics Performance Overview
                    </h1>

                    <p class="text-green-50 text-sm sm:text-base mt-3 leading-relaxed">
                        Pantau kinerja pengiriman, ketepatan waktu,
                        keterlambatan, exception, dan performa carrier
                        berdasarkan data operasional RM Trace.
                    </p>
                </div>

                <div class="absolute -right-10 -bottom-20 w-64 h-64 rounded-full bg-white/10"></div>
                <div class="absolute right-28 -top-20 w-48 h-48 rounded-full bg-white/10"></div>

            </section>

            {{-- DELIVERY PERFORMANCE --}}
            <section class="space-y-4">

                <div>
                    <h3 class="text-lg font-bold text-slate-800">
                        Delivery Performance
                    </h3>
                    <p class="text-sm text-slate-500">
                        Ringkasan performa pengiriman berdasarkan data aktual.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                    {{-- ON TIME RATE --}}
                    <div class="bg-white rounded-2xl border border-green-100 p-5 shadow-sm report-card">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    On-Time Delivery Rate
                                </p>

                                <h3 class="text-3xl font-bold text-green-600 mt-3">
                                    {{ number_format($onTimeDeliveryRate, 2) }}%
                                </h3>
                            </div>

                            <div class="w-11 h-11 rounded-xl bg-green-100 flex items-center justify-center text-green-700">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-xs text-slate-400 mt-4">
                            {{ number_format($onTimeDeliveries) }} pengiriman tepat waktu
                        </p>
                    </div>

                    {{-- LATE RATE --}}
                    <div class="bg-white rounded-2xl border border-red-100 p-5 shadow-sm report-card">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Late Delivery Rate
                                </p>

                                <h3 class="text-3xl font-bold text-red-600 mt-3">
                                    {{ number_format($lateDeliveryRate, 2) }}%
                                </h3>
                            </div>

                            <div class="w-11 h-11 rounded-xl bg-red-100 flex items-center justify-center text-red-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9" stroke-width="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 7v5l3 2"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-xs text-slate-400 mt-4">
                            {{ number_format($lateDeliveries) }} pengiriman terlambat
                        </p>
                    </div>

                    {{-- TOTAL SHIPMENTS --}}
                    <div class="bg-white rounded-2xl border border-sky-100 p-5 shadow-sm report-card">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Total Shipments
                                </p>

                                <h3 class="text-3xl font-bold text-sky-600 mt-3">
                                    {{ number_format($totalShipments) }}
                                </h3>
                            </div>

                            <div class="w-11 h-11 rounded-xl bg-sky-100 flex items-center justify-center text-sky-700">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-xs text-slate-400 mt-4">
                            {{ number_format($deliveredShipments) }} shipment selesai
                        </p>
                    </div>

                    {{-- OVERDUE --}}
                    <div class="bg-white rounded-2xl border border-orange-100 p-5 shadow-sm report-card">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Overdue Shipments
                                </p>

                                <h3 class="text-3xl font-bold text-orange-600 mt-3">
                                    {{ number_format($overdueShipments) }}
                                </h3>
                            </div>

                            <div class="w-11 h-11 rounded-xl bg-orange-100 flex items-center justify-center text-orange-700">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v4m0 4h.01M10.3 3.9L2.7 17.2A2 2 0 004.4 20h15.2a2 2 0 001.7-2.8L13.7 3.9a2 2 0 00-3.4 0z"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-xs text-slate-400 mt-4">
                            {{ number_format($inTransitShipments) }} shipment sedang transit
                        </p>
                    </div>

                </div>

                <div class="bg-sky-50 border border-sky-100 rounded-xl px-4 py-3">
                    <p class="text-xs text-sky-800 leading-relaxed">
                        <strong>Catatan KPI:</strong>
                        On-Time dan Late Delivery Rate hanya menghitung shipment
                        berstatus DELIVERED yang memiliki actual_delivery dan
                        estimated_delivery. Overdue menghitung shipment yang
                        belum selesai tetapi estimasi pengirimannya sudah terlewati.
                    </p>
                </div>

            </section>

            {{-- SHIPMENT TRENDS & EXCEPTION BY TYPE --}}
            <section class="space-y-4">

                <div>
                    <h3 class="text-lg font-bold text-slate-800">
                        Shipment & Exception Analytics
                    </h3>
                    <p class="text-sm text-slate-500">
                        Tren jumlah pengiriman dan distribusi jenis kendala operasional.
                    </p>
                </div>

                @php
                    $exceptionColors = [
                        '#16a34a',
                        '#0ea5e9',
                        '#f59e0b',
                        '#ef4444',
                        '#8b5cf6',
                        '#64748b',
                        '#14b8a6',
                        '#ec4899',
                        '#6366f1',
                        '#84cc16'
                    ];
                @endphp

                <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

                    {{-- SHIPMENT TRENDS --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 sm:p-6 report-card">

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5">
                            <div>
                                <h4 class="font-bold text-slate-800">
                                    Shipment Trends
                                </h4>

                                <p class="text-sm text-slate-500 mt-1">
                                    Jumlah shipment selama enam bulan terakhir.
                                </p>
                            </div>

                            <span class="text-xs font-semibold text-sky-700 bg-sky-50 px-3 py-2 rounded-lg w-fit">
                                Last 6 Months
                            </span>
                        </div>

                        <div class="relative h-80 chart-print-container">
                            <canvas id="shipmentTrendChart"></canvas>
                        </div>

                    </div>

                    {{-- EXCEPTION BY TYPE --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 sm:p-6 report-card">

                        <div class="mb-5">
                            <h4 class="font-bold text-slate-800">
                                Exception by Type
                            </h4>

                            <p class="text-sm text-slate-500 mt-1">
                                Persentase exception berdasarkan jenis kendala.
                            </p>
                        </div>

                        @if($exceptionAnalysis->isNotEmpty())

                            <div class="relative h-72 chart-print-container">
                                <canvas id="exceptionChart"></canvas>
                            </div>

                            {{-- MANUAL COLOR LEGEND --}}
                            <div class="mt-5 pt-4 border-t border-slate-100">

                                <p class="text-xs font-semibold text-slate-500 mb-3">
                                    Keterangan Jenis Exception
                                </p>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                                    @foreach($exceptionAnalysis as $index => $exception)

                                        <div class="flex items-center justify-between gap-3">

                                            <div class="flex items-center gap-2 min-w-0">

                                                <span
                                                    class="w-3 h-3 rounded-full flex-shrink-0"
                                                    style="background-color: {{ $exceptionColors[$index % count($exceptionColors)] }}">
                                                </span>

                                                <span class="text-sm text-slate-600 break-words">
                                                    {{ str_replace('_', ' ', $exception->exception_type) }}
                                                </span>

                                            </div>

                                            <span class="text-sm font-semibold text-slate-800 whitespace-nowrap">
                                                {{ number_format($exception->total) }} kasus
                                            </span>

                                        </div>

                                    @endforeach

                                </div>

                            </div>

                        @else

                            <div class="h-72 flex items-center justify-center text-center">
                                <p class="text-slate-400 text-sm">
                                    Belum ada data exception untuk dianalisis.
                                </p>
                            </div>

                        @endif

                    </div>

                </div>

            </section>

            {{-- EXCEPTION SUMMARY --}}
            <section class="space-y-4">

                <div>
                    <h3 class="text-lg font-bold text-slate-800">
                        Exception Summary
                    </h3>
                    <p class="text-sm text-slate-500">
                        Ringkasan jumlah exception berdasarkan status dan tingkat keparahan.
                    </p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-4">

                    <div class="bg-white rounded-xl border border-slate-100 p-4 shadow-sm report-card">
                        <p class="text-xs text-slate-500">Total Exceptions</p>
                        <h4 class="text-2xl font-bold text-slate-800 mt-2">
                            {{ number_format($totalExceptions) }}
                        </h4>
                    </div>

                    <div class="bg-white rounded-xl border border-yellow-100 p-4 shadow-sm report-card">
                        <p class="text-xs text-slate-500">Open</p>
                        <h4 class="text-2xl font-bold text-yellow-600 mt-2">
                            {{ number_format($openExceptions) }}
                        </h4>
                    </div>

                    <div class="bg-white rounded-xl border border-blue-100 p-4 shadow-sm report-card">
                        <p class="text-xs text-slate-500">Investigating</p>
                        <h4 class="text-2xl font-bold text-blue-600 mt-2">
                            {{ number_format($investigatingExceptions) }}
                        </h4>
                    </div>

                    <div class="bg-white rounded-xl border border-green-100 p-4 shadow-sm report-card">
                        <p class="text-xs text-slate-500">Resolved</p>
                        <h4 class="text-2xl font-bold text-green-600 mt-2">
                            {{ number_format($resolvedExceptions) }}
                        </h4>
                    </div>

                    <div class="bg-white rounded-xl border border-red-100 p-4 shadow-sm report-card">
                        <p class="text-xs text-slate-500">Critical</p>
                        <h4 class="text-2xl font-bold text-red-600 mt-2">
                            {{ number_format($criticalExceptions) }}
                        </h4>
                    </div>

                    <div class="bg-white rounded-xl border border-orange-100 p-4 shadow-sm report-card">
                        <p class="text-xs text-slate-500">High Severity</p>
                        <h4 class="text-2xl font-bold text-orange-600 mt-2">
                            {{ number_format($highExceptions) }}
                        </h4>
                    </div>

                </div>

            </section>

            {{-- DELAY ANALYSIS --}}
            <section class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden report-card">

                <div class="p-5 sm:p-6 border-b border-slate-100">
                    <h3 class="text-lg font-bold text-slate-800">
                        Delay Analysis
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Daftar shipment yang telah selesai tetapi melewati estimasi pengiriman.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[850px] text-sm text-left">

                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                            <tr>
                                <th class="px-5 py-4">Tracking Number</th>
                                <th class="px-5 py-4">Shipment</th>
                                <th class="px-5 py-4">Customer</th>
                                <th class="px-5 py-4">Carrier</th>
                                <th class="px-5 py-4">Estimated Delivery</th>
                                <th class="px-5 py-4">Actual Delivery</th>
                                <th class="px-5 py-4">Delay</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse($lateShipmentRecords as $shipment)

                                @php
                                    $delayMinutes = $shipment->estimated_delivery
                                        ->diffInMinutes($shipment->actual_delivery);
                                @endphp

                                <tr class="hover:bg-slate-50 transition">

                                    <td class="px-5 py-4 font-semibold text-sky-700">
                                        {{ $shipment->tracking_number }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-700">
                                        {{ $shipment->shipment_name ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $shipment->customer?->name ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $shipment->carrier?->name ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                        {{ $shipment->estimated_delivery->format('d M Y H:i') }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                        {{ $shipment->actual_delivery->format('d M Y H:i') }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex px-2.5 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">
                                            {{ floor($delayMinutes / 60) }}j
                                            {{ $delayMinutes % 60 }}m
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="px-5 py-12 text-center">
                                        <p class="font-medium text-slate-600">
                                            Belum ada pengiriman terlambat.
                                        </p>
                                        <p class="text-xs text-slate-400 mt-1">
                                            Data akan muncul ketika ada shipment DELIVERED yang melewati estimasi.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

                <div class="px-5 py-3 border-t border-slate-100">
                    <p class="text-xs text-slate-400">
                        Menampilkan maksimal 10 shipment terlambat terbaru.
                    </p>
                </div>

            </section>

            {{-- CARRIER PERFORMANCE --}}
            <section class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden report-card">

                <div class="p-5 sm:p-6 border-b border-slate-100">
                    <h3 class="text-lg font-bold text-slate-800">
                        Carrier Performance
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Perbandingan jumlah pengiriman dan ketepatan waktu setiap carrier.
                    </p>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[750px] text-sm text-left">

                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                            <tr>
                                <th class="px-5 py-4">Carrier</th>
                                <th class="px-5 py-4">Total Shipments</th>
                                <th class="px-5 py-4">Delivered</th>
                                <th class="px-5 py-4">On-Time</th>
                                <th class="px-5 py-4">On-Time Rate</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse($carrierPerformance as $carrier)

                                <tr class="hover:bg-slate-50 transition">

                                    <td class="px-5 py-4 font-semibold text-slate-800">
                                        {{ $carrier->name }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ number_format($carrier->total_shipments) }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ number_format($carrier->delivered_shipments) }}
                                    </td>

                                    <td class="px-5 py-4 text-green-700 font-medium">
                                        {{ number_format($carrier->on_time_shipments) }}
                                    </td>

                                    <td class="px-5 py-4">

                                        <div class="flex items-center gap-3">

                                            <div class="w-24 bg-slate-100 rounded-full h-2 overflow-hidden">
                                                <div
                                                    class="bg-green-500 h-2 rounded-full"
                                                    style="width: {{ min(100, $carrier->on_time_rate) }}%">
                                                </div>
                                            </div>

                                            <span class="text-xs font-semibold text-slate-700 whitespace-nowrap">
                                                {{ number_format($carrier->on_time_rate, 2) }}%
                                            </span>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center text-slate-400">
                                        Belum ada data carrier untuk ditampilkan.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>

            {{-- REPORT FOOTNOTE --}}
            <div class="bg-sky-50 border border-sky-100 rounded-xl p-4">
                <p class="text-xs text-sky-800 leading-relaxed">
                    <strong>Informasi:</strong>
                    Laporan ini dihasilkan berdasarkan data yang tersimpan
                    di database RM Trace. Akurasi analisis bergantung pada
                    kelengkapan data shipment, jadwal pengiriman, status,
                    exception, dan carrier.
                </p>
            </div>

            {{-- FOOTER CETAK LAMA --}}
            <div class="hidden print-only-footer">
                <hr class="border-slate-300 mb-3">
                <p class="text-xs text-slate-500 text-center">
                    RM Trace | Logistics Management | Generated {{ now()->format('d M Y H:i') }}
                </p>
            </div>

        </div>
        {{-- END REPORT PRINT AREA --}}

    </div>

    {{-- ================================================= --}}
    {{-- STYLES --}}
    {{-- ================================================= --}}

    @push('styles')
        <style>

            #shipmentTrendChart,
            #exceptionChart {
                max-width: 100%;
            }

            .print-only-header,
            .print-only-footer,
            .print-only-receipt {
                display: none;
            }

            @media print {

                @page {
                    size: 80mm auto;
                    margin: 4mm;
                }

                html,
                body {
                    background: #ffffff !important;
                    width: 100% !important;
                    height: auto !important;
                    overflow: visible !important;
                }

                body * {
                    visibility: hidden !important;
                }

                #report-print-area {
                    position: absolute !important;
                    top: 0 !important;
                    left: 0 !important;
                    width: 72mm !important;
                    max-width: 72mm !important;
                    padding: 0 !important;
                    margin: 0 !important;
                    background: #ffffff !important;
                    overflow: visible !important;
                    visibility: visible !important;
                }

                #report-print-area > :not(#print-receipt) {
                    display: none !important;
                }

                #print-receipt,
                #print-receipt * {
                    visibility: visible !important;
                }

                #print-receipt {
                    display: block !important;
                    width: 72mm !important;
                    max-width: 72mm !important;
                    padding: 3mm !important;
                    margin: 0 auto !important;
                    background: #ffffff !important;
                    color: #0f172a !important;
                    font-family: Arial, sans-serif !important;
                    font-size: 11px !important;
                    line-height: 1.5 !important;
                    box-shadow: none !important;
                }

                #print-receipt * {
                    box-shadow: none !important;
                    animation: none !important;
                    transition: none !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }

                .print-only-header,
                .print-only-footer,
                .no-print {
                    display: none !important;
                }

                * {
                    animation: none !important;
                    transition: none !important;
                }

            }

        </style>
    @endpush

    {{-- ================================================= --}}
    {{-- CHARTS & PRINT SCRIPTS --}}
    {{-- ================================================= --}}

    @push('scripts')

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>

            let shipmentTrendChartInstance = null;
            let exceptionChartInstance = null;

            // ==========================================
            // PRINT REPORT
            // ==========================================

            function printReport() {
                window.print();
            }

            // ==========================================
            // SAVE AS PDF
            // ==========================================

            function saveReportAsPDF() {
                window.print();
            }

            // ==========================================
            // CHART INITIALIZATION
            // ==========================================

            document.addEventListener('DOMContentLoaded', function () {

                // ==========================================
                // SHIPMENT TRENDS CHART
                // ==========================================

                const trendCanvas = document.getElementById('shipmentTrendChart');

                if (trendCanvas && typeof Chart !== 'undefined') {

                    shipmentTrendChartInstance = new Chart(trendCanvas, {

                        type: 'bar',

                        data: {
                            labels: @json($shipmentTrends->pluck('month')),

                            datasets: [{
                                label: 'Total Shipments',
                                data: @json($shipmentTrends->pluck('total')),

                                backgroundColor: 'rgba(14, 165, 233, 0.75)',
                                borderColor: 'rgb(2, 132, 199)',
                                borderWidth: 1,
                                borderRadius: 7,
                                maxBarThickness: 55
                            }]
                        },

                        options: {

                            responsive: true,
                            maintainAspectRatio: false,

                            animation: {
                                duration: 0
                            },

                            plugins: {

                                legend: {
                                    display: true,
                                    position: 'bottom',

                                    labels: {
                                        usePointStyle: true,
                                        pointStyle: 'circle',
                                        padding: 20
                                    }
                                },

                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return 'Total Shipments: ' + context.raw;
                                        }
                                    }
                                }
                            },

                            scales: {

                                y: {
                                    beginAtZero: true,

                                    ticks: {
                                        precision: 0
                                    },

                                    grid: {
                                        color: 'rgba(148, 163, 184, 0.15)'
                                    }
                                },

                                x: {
                                    grid: {
                                        display: false
                                    }
                                }

                            }

                        }

                    });

                }

                // ==========================================
                // CUSTOM PERCENTAGE LABEL PLUGIN
                // ==========================================

                const exceptionPercentageLabels = {

                    id: 'exceptionPercentageLabels',

                    // Persentase di tengah setiap irisan donat
                    afterDatasetsDraw(chart) {

                        const dataset = chart.data.datasets[0];

                        if (!dataset || !dataset.data || dataset.data.length === 0) {
                            return;
                        }

                        const values = dataset.data.map(
                            value => Number(value) || 0
                        );

                        const total = values.reduce(
                            (sum, value) => sum + value,
                            0
                        );

                        if (total <= 0) {
                            return;
                        }

                        const meta = chart.getDatasetMeta(0);
                        const ctx = chart.ctx;

                        ctx.save();

                        meta.data.forEach((arc, index) => {

                            const value = values[index];

                            if (value <= 0) {
                                return;
                            }

                            const percentage = (value / total) * 100;

                            // Lewati irisan yang terlalu kecil
                            // agar label tidak bertumpuk
                            if (percentage < 3) {
                                return;
                            }

                            // Posisi tengah irisan donat
                            const position = arc.getCenterPoint();

                            ctx.font = 'bold 12px Arial';
                            ctx.fillStyle = '#ffffff';
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'middle';

                            ctx.shadowColor = 'rgba(0, 0, 0, 0.35)';
                            ctx.shadowBlur = 3;

                            ctx.fillText(
                                percentage.toFixed(1) + '%',
                                position.x,
                                position.y
                            );

                        });

                        ctx.restore();

                    },

                    // Jumlah total di tengah lubang donat
                    afterDraw(chart) {

                        const dataset = chart.data.datasets[0];

                        if (!dataset || !dataset.data) {
                            return;
                        }

                        const total = dataset.data.reduce(
                            (sum, value) => sum + Number(value || 0),
                            0
                        );

                        const meta = chart.getDatasetMeta(0);

                        if (!meta.data || !meta.data.length) {
                            return;
                        }

                        const ctx = chart.ctx;

                        const centerX = meta.data[0].x;
                        const centerY = meta.data[0].y;

                        ctx.save();

                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';

                        ctx.font = 'bold 11px Arial';
                        ctx.fillStyle = '#64748b';

                        ctx.fillText(
                            'TOTAL',
                            centerX,
                            centerY - 10
                        );

                        ctx.font = 'bold 22px Arial';
                        ctx.fillStyle = '#0f172a';

                        ctx.fillText(
                            total.toLocaleString('id-ID'),
                            centerX,
                            centerY + 12
                        );

                        ctx.restore();

                    }

                };

                // ==========================================
                // EXCEPTION BY TYPE - DOUGHNUT CHART
                // ==========================================

                const exceptionCanvas = document.getElementById('exceptionChart');

                if (exceptionCanvas && typeof Chart !== 'undefined') {

                    const exceptionLabels = @json($exceptionAnalysis->pluck('exception_type')->values());

                    const exceptionValues = @json($exceptionAnalysis->pluck('total')->values());

                    const exceptionColors = [
                        '#16a34a',
                        '#0ea5e9',
                        '#f59e0b',
                        '#ef4444',
                        '#8b5cf6',
                        '#64748b',
                        '#14b8a6',
                        '#ec4899',
                        '#6366f1',
                        '#84cc16'
                    ];

                    exceptionChartInstance = new Chart(exceptionCanvas, {

                        type: 'doughnut',

                        data: {

                            labels: exceptionLabels,

                            datasets: [{

                                label: 'Exceptions',

                                data: exceptionValues,

                                backgroundColor: exceptionValues.map(
                                    (value, index) =>
                                        exceptionColors[index % exceptionColors.length]
                                ),

                                borderWidth: 3,
                                borderColor: '#ffffff',
                                hoverOffset: 8

                            }]

                        },

                        plugins: [
                            exceptionPercentageLabels
                        ],

                        options: {

                            responsive: true,
                            maintainAspectRatio: false,

                            cutout: '55%',

                            animation: {
                                duration: 0
                            },

                            plugins: {

                                legend: {
                                    display: false
                                },

                                tooltip: {

                                    callbacks: {

                                        label: function(context) {

                                            const total = context.dataset.data.reduce(
                                                (sum, item) => sum + Number(item || 0),
                                                0
                                            );

                                            const percentage = total > 0
                                                ? (
                                                    Number(context.raw) / total * 100
                                                ).toFixed(1)
                                                : '0.0';

                                            return context.label + ': '
                                                + context.raw
                                                + ' kasus ('
                                                + percentage
                                                + '%)';

                                        }

                                    }

                                }

                            }

                        }

                    });

                }

            });

            // ==========================================
            // PREPARE CHARTS BEFORE PRINTING
            // ==========================================

            window.addEventListener('beforeprint', function () {

                if (shipmentTrendChartInstance) {
                    shipmentTrendChartInstance.resize();
                    shipmentTrendChartInstance.update('none');
                }

                if (exceptionChartInstance) {
                    exceptionChartInstance.resize();
                    exceptionChartInstance.update('none');
                }

            });

        </script>

    @endpush

</x-app-layout>
