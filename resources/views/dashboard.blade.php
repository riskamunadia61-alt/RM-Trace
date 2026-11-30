
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Dashboard RM Trace
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Logistics Management & Shipment Tracking
                </p>
            </div>

            <div class="flex items-center gap-2">
                <span class="inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                    <span class="mr-2 h-2 w-2 rounded-full bg-green-500"></span>
                    System Active
                </span>
            </div>
        </div>
    </x-slot>

    <div class="w-full space-y-6 px-4 py-6 sm:px-6 lg:px-8">

        {{-- WELCOME BANNER --}}
        <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-green-700 via-green-600 to-sky-600 p-7 text-white shadow-lg sm:p-10">
            <div class="relative z-10 max-w-4xl">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-green-100">
                    Welcome to
                </p>

                <h1 class="mt-1 text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                    RM Trace
                </h1>

                <h2 class="mt-3 text-lg font-semibold text-sky-100 sm:text-xl">
                    Logistics Monitoring Dashboard
                </h2>

                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-green-50 sm:text-base">
                    Pantau aktivitas pengiriman, lokasi, status perjalanan,
                    serta performa operasional logistik melalui satu dashboard.
                </p>
            </div>

            <div class="pointer-events-none absolute -right-10 -top-16 h-64 w-64 rounded-full border-[30px] border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-28 right-32 h-64 w-64 rounded-full border-[30px] border-white/10"></div>
            <div class="pointer-events-none absolute right-8 top-8 hidden opacity-20 lg:block">
                <svg class="h-40 w-40" viewBox="0 0 100 100" fill="none">
                    <circle cx="50" cy="50" r="42" stroke="white" stroke-width="2"/>
                    <path d="M8 50H92M50 8C34 25 34 75 50 92M50 8C66 25 66 75 50 92M15 30H85M15 70H85"
                          stroke="white" stroke-width="1.5"/>
                </svg>
            </div>
        </section>

        {{-- KPI CARDS --}}
        <section>
            <div class="mb-4">
                <h3 class="text-lg font-bold text-slate-800">Ringkasan Operasional</h3>
                <p class="text-sm text-slate-500">Informasi utama aktivitas pengiriman.</p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- TOTAL SHIPMENTS --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Shipments</p>
                            <h3 class="mt-2 text-3xl font-extrabold text-slate-800">
                                {{ number_format($totalShipments ?? 0) }}
                            </h3>
                        </div>

                        <div class="rounded-2xl bg-sky-50 p-3">
                            <svg class="h-12 w-12 text-sky-600" viewBox="0 0 64 64" fill="none">
                                <path d="M8 20L32 8L56 20L32 32L8 20Z" fill="#38BDF8"/>
                                <path d="M8 20V45L32 57V32L8 20Z" fill="#0284C7"/>
                                <path d="M56 20V45L32 57V32L56 20Z" fill="#0369A1"/>
                                <path d="M20 14L44 26" stroke="white" stroke-width="2" opacity=".8"/>
                                <path d="M20 26V43" stroke="white" stroke-width="2" opacity=".7"/>
                                <path d="M44 26V43" stroke="white" stroke-width="2" opacity=".7"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-slate-400">Seluruh data pengiriman</p>
                </div>

                {{-- IN TRANSIT --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">In Transit</p>
                            <h3 class="mt-2 text-3xl font-extrabold text-sky-600">
                                {{ number_format($inTransitShipments ?? 0) }}
                            </h3>
                        </div>

                        <div class="rounded-2xl bg-sky-50 p-3">
                            <svg class="h-12 w-12" viewBox="0 0 64 64" fill="none">
                                <path d="M5 18C5 15.8 6.8 14 9 14H37C39.2 14 41 15.8 41 18V43H5V18Z" fill="#38BDF8"/>
                                <path d="M41 25H50L59 35V43H41V25Z" fill="#0284C7"/>
                                <path d="M45 29H49L55 36H45V29Z" fill="#E0F2FE"/>
                                <path d="M9 21H36V36H9V21Z" fill="#E0F2FE"/>
                                <path d="M5 39H59V45H5V39Z" fill="#0369A1"/>
                                <circle cx="17" cy="46" r="6" fill="#334155"/>
                                <circle cx="17" cy="46" r="2.7" fill="#CBD5E1"/>
                                <circle cx="48" cy="46" r="6" fill="#334155"/>
                                <circle cx="48" cy="46" r="2.7" fill="#CBD5E1"/>
                                <path d="M11 51H54" stroke="#94A3B8" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-slate-400">Pengiriman dalam perjalanan</p>
                </div>

                {{-- DELIVERED --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Delivered</p>
                            <h3 class="mt-2 text-3xl font-extrabold text-green-600">
                                {{ number_format($deliveredShipments ?? 0) }}
                            </h3>
                        </div>

                        <div class="rounded-2xl bg-green-50 p-3">
                            <svg class="h-12 w-12" viewBox="0 0 64 64" fill="none">
                                <path d="M8 21L32 9L56 21L32 33L8 21Z" fill="#86EFAC"/>
                                <path d="M8 21V46L32 58V33L8 21Z" fill="#16A34A"/>
                                <path d="M56 21V46L32 58V33L56 21Z" fill="#15803D"/>
                                <path d="M32 33V58" stroke="#DCFCE7" stroke-width="2"/>
                                <path d="M23 39L29 45L42 31" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-slate-400">Pengiriman telah selesai</p>
                </div>

                {{-- ACTIVE EXCEPTIONS --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Active Exceptions</p>
                            <h3 class="mt-2 text-3xl font-extrabold text-amber-600">
                                {{ number_format($activeExceptions ?? 0) }}
                            </h3>
                        </div>

                        <div class="rounded-2xl bg-amber-50 p-3">
                            <svg class="h-12 w-12" viewBox="0 0 64 64" fill="none">
                                <path d="M27 9C29.2 5 34.8 5 37 9L58 47C60.1 51 57.3 56 52.8 56H11.2C6.7 56 3.9 51 6 47L27 9Z" fill="#FBBF24"/>
                                <path d="M32 20V37" stroke="#92400E" stroke-width="5" stroke-linecap="round"/>
                                <circle cx="32" cy="46" r="2.8" fill="#92400E"/>
                                <path d="M27 10L7 47C5 51 8 55 12 55H52C56 55 59 51 57 47L37 10"
                                      stroke="#F59E0B" stroke-width="1.5"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-slate-400">Pengecualian yang belum selesai</p>
                </div>

            </div>
        </section>

        {{-- CHARTS --}}
        <section>
            <div class="mb-4">
                <h3 class="text-lg font-bold text-slate-800">Analisis Pengiriman</h3>
                <p class="text-sm text-slate-500">Visualisasi status dan distribusi pengiriman.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <h4 class="font-semibold text-slate-800">Shipment Status</h4>
                    <p class="mb-4 text-xs text-slate-400">Distribusi berdasarkan status pengiriman.</p>
                    <div class="relative h-72">
                        <canvas id="shipmentStatusChart"></canvas>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <h4 class="font-semibold text-slate-800">Carrier Distribution</h4>
                    <p class="mb-4 text-xs text-slate-400">Jumlah pengiriman berdasarkan carrier dan status shipment.</p>
                    <div class="relative h-72">
                        <canvas id="carrierChart"></canvas>
                    </div>
                </div>
            </div>
        </section>

        {{-- GLOBAL SHIPMENT MAP --}}
        <section class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Global Shipment Map</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Visualisasi lokasi, segmen transportasi, dan perjalanan shipment berdasarkan data rute serta tracking events.
                    </p>
                </div>

                <div class="flex max-w-full flex-wrap items-center gap-x-5 gap-y-3 text-xs font-medium text-slate-600 sm:justify-end">
                    <span class="flex items-center gap-2">
                        <span class="inline-block w-8 border-t-[3px] border-dashed border-sky-600"></span>
                        <span>Sea</span>
                    </span>

                    <span class="flex items-center gap-2">
                        <span class="inline-block w-8 border-t-[3px] border-dotted border-purple-600"></span>
                        <span>Air</span>
                    </span>

                    <span class="flex items-center gap-2">
                        <span class="inline-block w-8 border-t-[3px] border-solid border-green-600"></span>
                        <span>Road</span>
                    </span>

                    <span class="flex items-center gap-2">
                        <span class="inline-block w-8 border-t-[3px] border-dashed border-slate-500"></span>
                        <span>Fallback</span>
                    </span>
                </div>
            </div>

            <div id="shipmentMap" class="z-0 h-[450px] w-full sm:h-[550px] lg:h-[650px]"></div>

            <div class="border-t border-slate-100 px-5 py-3">
                <p class="text-xs leading-relaxed text-slate-400">
                    Catatan: Peta menggunakan geometri rute tersimpan jika tersedia.
                    Jika belum tersedia, garis hanya menjadi penghubung ilustratif
                    antara titik asal dan tujuan, bukan jalur transportasi aktual
                    atau posisi GPS real-time.
                </p>
            </div>
        </section>

        {{-- RECENT SHIPMENTS --}}
        <section class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
            <div class="flex flex-col gap-2 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Recent Shipments</h3>
                    <p class="text-sm text-slate-500">Daftar pengiriman terbaru yang tercatat di sistem.</p>
                </div>

                <a href="{{ route('shipments.index') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700">
                    Lihat Semua Shipment
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="whitespace-nowrap px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tracking Number</th>
                            <th class="whitespace-nowrap px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Shipment</th>
                            <th class="whitespace-nowrap px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Origin</th>
                            <th class="whitespace-nowrap px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Destination</th>
                            <th class="whitespace-nowrap px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Carrier</th>
                            <th class="whitespace-nowrap px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($recentShipments as $shipment)
                            <tr class="transition hover:bg-slate-50">
                                <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-sky-700">
                                    {{ $shipment->tracking_number }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-700">
                                    {{ $shipment->shipment_name ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                    {{ $shipment->origin ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                    {{ $shipment->destination ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                    {{ $shipment->carrier->name ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    @php
                                        $statusClass = match($shipment->status) {
                                            'DELIVERED' => 'bg-green-100 text-green-700',
                                            'IN_TRANSIT' => 'bg-sky-100 text-sky-700',
                                            'CANCELLED' => 'bg-red-100 text-red-700',
                                            'EXCEPTION' => 'bg-amber-100 text-amber-700',
                                            default => 'bg-slate-100 text-slate-700',
                                        };
                                    @endphp

                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                        {{ str_replace('_', ' ', $shipment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-400">
                                    Belum ada data shipment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <footer class="py-2 text-center text-xs text-slate-400">
            RM Trace &copy; {{ date('Y') }} — Logistics Management System
        </footer>
    </div>

    {{-- LIBRARIES --}}
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
              integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
              crossorigin=""/>
    @endpush

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
                integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
                crossorigin=""></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                // -----------------------------------------
                // HTML ESCAPE HELPER
                // -----------------------------------------
                function escapeHtml(value) {
                    return String(value ?? '')
                        .replaceAll('&', '&amp;')
                        .replaceAll('<', '&lt;')
                        .replaceAll('>', '&gt;')
                        .replaceAll('"', '&quot;')
                        .replaceAll("'", '&#039;');
                }

                // -----------------------------------------
                // CHART DATA
                // -----------------------------------------
                const statusLabels = @json($statusLabels ?? []);
                const statusCounts = @json($statusCounts ?? []);
                const carrierLabels = @json($carrierLabels ?? []);
                const carrierStatusDatasets = @json($carrierStatusDatasets ?? []);

                const statusColors = {
                    'Booked': '#3B82F6',
                    'In Transit': '#0D9488',
                    'Delivered': '#16A34A',
                    'Delayed': '#DC2626',
                    'Cancelled': '#64748B',
                    'Exception': '#F59E0B',
                    'Other': '#94A3B8'
                };

                // -----------------------------------------
                // PLUGIN JUMLAH TOTAL DI TENGAH DONUT
                // -----------------------------------------
                const doughnutCenterPlugin = {
                    id: 'doughnutCenterText',

                    afterDraw(chart) {
                        const { ctx, chartArea } = chart;

                        if (!chartArea) return;

                        const values = chart.data.datasets[0].data || [];

                        const total = values.reduce(
                            (sum, value) => sum + Number(value || 0),
                            0
                        );

                        const centerX = (chartArea.left + chartArea.right) / 2;
                        const centerY = (chartArea.top + chartArea.bottom) / 2;

                        ctx.save();
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';

                        ctx.fillStyle = '#0F172A';
                        ctx.font = 'bold 27px Arial';
                        ctx.fillText(
                            total.toLocaleString('id-ID'),
                            centerX,
                            centerY - 9
                        );

                        ctx.fillStyle = '#64748B';
                        ctx.font = '12px Arial';
                        ctx.fillText(
                            'Total Shipment',
                            centerX,
                            centerY + 17
                        );

                        ctx.restore();
                    }
                };

                // -----------------------------------------
                // SHIPMENT STATUS DOUGHNUT CHART
                // -----------------------------------------
                const statusCanvas = document.getElementById('shipmentStatusChart');

                if (statusCanvas && typeof Chart !== 'undefined') {
                    new Chart(statusCanvas, {
                        type: 'doughnut',

                        plugins: [doughnutCenterPlugin],

                        data: {
                            labels: statusLabels,

                            datasets: [{
                                data: statusCounts,

                                backgroundColor: statusLabels.map(
                                    label => statusColors[label] ?? '#94A3B8'
                                ),

                                borderColor: '#FFFFFF',
                                borderWidth: 3,
                                hoverOffset: 7
                            }]
                        },

                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '70%',

                            plugins: {
                                legend: {
                                    position: 'bottom',

                                    labels: {
                                        usePointStyle: true,
                                        pointStyle: 'circle',
                                        padding: 14,

                                        generateLabels(chart) {
                                            const values = chart.data.datasets[0].data || [];

                                            const total = values.reduce(
                                                (sum, value) => sum + Number(value || 0),
                                                0
                                            );

                                            return chart.data.labels.map((label, index) => {
                                                const count = Number(values[index] || 0);

                                                const percentage = total > 0
                                                    ? (count / total) * 100
                                                    : 0;

                                                const color = statusColors[label] ?? '#94A3B8';

                                                return {
                                                    text: `${label}: ${count} (${percentage.toFixed(1)}%)`,
                                                    fillStyle: color,
                                                    strokeStyle: color,
                                                    lineWidth: 0,
                                                    hidden: !chart.getDataVisibility(index),
                                                    index
                                                };
                                            });
                                        }
                                    }
                                },

                                tooltip: {
                                    callbacks: {
                                        label(context) {
                                            const count = Number(context.raw || 0);

                                            const total = context.dataset.data.reduce(
                                                (sum, value) => sum + Number(value || 0),
                                                0
                                            );

                                            const percentage = total > 0
                                                ? (count / total) * 100
                                                : 0;

                                            return `${context.label}: ${count} shipment (${percentage.toFixed(1)}%)`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }

                // -----------------------------------------
                // CARRIER DISTRIBUTION STACKED BAR CHART
                // -----------------------------------------
                const carrierCanvas = document.getElementById('carrierChart');

                if (
                    carrierCanvas &&
                    typeof Chart !== 'undefined' &&
                    Array.isArray(carrierStatusDatasets)
                ) {
                    new Chart(carrierCanvas, {
                        type: 'bar',

                        data: {
                            labels: carrierLabels,

                            datasets: carrierStatusDatasets.map(dataset => ({
                                label: dataset.label,
                                data: dataset.data,
                                backgroundColor: dataset.backgroundColor,

                                // Ukuran batang
                                barThickness: 55,
                                maxBarThickness: 55,
                                categoryPercentage: 0.70,
                                barPercentage: 0.85,

                                // Tampilan batang
                                borderRadius: 4,
                                borderSkipped: false,

                                // Menggabungkan status dalam satu batang carrier
                                stack: 'shipment-status'
                            }))
                        },

                        options: {
                            responsive: true,
                            maintainAspectRatio: false,

                            interaction: {
                                mode: 'index',
                                intersect: false
                            },

                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'bottom',

                                    labels: {
                                        usePointStyle: true,
                                        pointStyle: 'circle',
                                        padding: 14,
                                        boxWidth: 10,
                                        boxHeight: 10
                                    }
                                },

                                tooltip: {
                                    callbacks: {
                                        label(context) {
                                            const value = Number(
                                                context.parsed.y ?? 0
                                            );

                                            return `${context.dataset.label}: ${value} shipment`;
                                        },

                                        footer(items) {
                                            const total = items.reduce(
                                                (sum, item) =>
                                                    sum + Number(item.parsed.y ?? 0),
                                                0
                                            );

                                            return `Total: ${total} shipment`;
                                        }
                                    }
                                }
                            },

                            scales: {
                                x: {
                                    stacked: true,

                                    grid: {
                                        display: false
                                    },

                                    ticks: {
                                        color: '#64748B'
                                    }
                                },

                                y: {
                                    stacked: true,
                                    beginAtZero: true,

                                    ticks: {
                                        precision: 0,
                                        color: '#64748B'
                                    },

                                    title: {
                                        display: true,
                                        text: 'Jumlah Shipment',
                                        color: '#64748B'
                                    }
                                }
                            }
                        }
                    });
                }

                // -----------------------------------------
                // MAP INITIALIZATION
                // -----------------------------------------
                const mapElement = document.getElementById('shipmentMap');

                if (!mapElement || typeof L === 'undefined') {
                    return;
                }

                const map = L.map('shipmentMap', {
                    scrollWheelZoom: true
                }).setView([20, 10], 2);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                const mapMarkers = @json($mapMarkers ?? []);
                const mapRoutes = @json($mapRoutes ?? []);
                const mapBounds = [];

                // -----------------------------------------
                // MARKER LOKASI: WARNA DAN SIMBOL
                // -----------------------------------------
                function getMarkerAppearance(marker) {
                    const type = String(marker.location_type ?? '').toLowerCase();

                    const markerTypes = Array.isArray(marker.marker_types)
                        ? marker.marker_types.map(value => String(value).toLowerCase())
                        : [];

                    if (type.includes('airport') || type.includes('air')) {
                        return {
                            color: '#7C3AED',
                            symbol: '✈',
                            title: 'Airport'
                        };
                    }

                    if (
                        type.includes('port') ||
                        type.includes('sea') ||
                        type.includes('harbor')
                    ) {
                        return {
                            color: '#0284C7',
                            symbol: '⚓',
                            title: 'Port'
                        };
                    }

                    if (
                        type.includes('warehouse') ||
                        type.includes('hub') ||
                        type.includes('distribution')
                    ) {
                        return {
                            color: '#16A34A',
                            symbol: '▦',
                            title: 'Warehouse / Hub'
                        };
                    }

                    if (
                        markerTypes.includes('origin') &&
                        !markerTypes.includes('destination')
                    ) {
                        return {
                            color: '#16A34A',
                            symbol: '●',
                            title: 'Origin'
                        };
                    }

                    if (
                        markerTypes.includes('destination') &&
                        !markerTypes.includes('origin')
                    ) {
                        return {
                            color: '#DC2626',
                            symbol: '⚑',
                            title: 'Destination'
                        };
                    }

                    if (markerTypes.includes('tracking')) {
                        return {
                            color: '#F59E0B',
                            symbol: '•',
                            title: 'Tracking Point'
                        };
                    }

                    return {
                        color: '#475569',
                        symbol: '⌖',
                        title: 'Location'
                    };
                }

                function createMarkerIcon(color, symbol) {
                    return L.divIcon({
                        className: 'rm-map-marker',

                        html: `
                            <div style="
                                width:34px;
                                height:34px;
                                display:flex;
                                align-items:center;
                                justify-content:center;
                                background:${color};
                                color:#fff;
                                border:3px solid #fff;
                                border-radius:50% 50% 50% 8px;
                                transform:rotate(-45deg);
                                box-shadow:0 3px 10px rgba(15,23,42,.35);
                            ">
                                <span style="
                                    display:block;
                                    font-size:15px;
                                    line-height:1;
                                    font-weight:800;
                                    transform:rotate(45deg);
                                ">${symbol}</span>
                            </div>
                        `,

                        iconSize: [34, 34],
                        iconAnchor: [17, 30],
                        popupAnchor: [0, -28]
                    });
                }

                // -----------------------------------------
                // MARKER POPUP CONTENT
                // -----------------------------------------
                function createMarkerPopup(marker) {
                    const shipments = Array.isArray(marker.shipments)
                        ? marker.shipments
                        : [];

                    const shipmentItems = shipments.length
                        ? shipments.map(function (shipment) {
                            const status = String(shipment.status ?? 'UNKNOWN')
                                .replaceAll('_', ' ');

                            return `
                                <div style="
                                    padding:8px 0;
                                    border-top:1px solid #e2e8f0;
                                ">
                                    <div style="
                                        font-weight:700;
                                        color:#0369a1;
                                        font-size:12px;
                                    ">
                                        ${escapeHtml(shipment.tracking_number ?? 'No tracking number')}
                                    </div>

                                    <div style="
                                        margin-top:2px;
                                        color:#475569;
                                        font-size:11px;
                                    ">
                                        ${escapeHtml(shipment.shipment_name ?? 'Shipment')}
                                    </div>

                                    <div style="
                                        display:inline-block;
                                        margin-top:5px;
                                        padding:3px 7px;
                                        border-radius:20px;
                                        background:#e0f2fe;
                                        color:#0369a1;
                                        font-size:10px;
                                        font-weight:700;
                                    ">
                                        ${escapeHtml(status)}
                                    </div>

                                    ${shipment.carrier ? `
                                        <div style="
                                            margin-top:3px;
                                            color:#64748b;
                                            font-size:10px;
                                        ">
                                            Carrier: ${escapeHtml(shipment.carrier)}
                                        </div>
                                    ` : ''}
                                </div>
                            `;
                        }).join('')
                        : `
                            <div style="
                                padding:8px 0;
                                border-top:1px solid #e2e8f0;
                                color:#94a3b8;
                                font-size:11px;
                            ">
                                Belum ada informasi shipment pada lokasi ini.
                            </div>
                        `;

                    return `
                        <div style="min-width:220px;max-width:280px">
                            <div style="
                                font-size:14px;
                                font-weight:800;
                                color:#0f172a;
                            ">
                                ${escapeHtml(marker.name ?? 'Location')}
                            </div>

                            <div style="
                                margin-top:3px;
                                color:#64748b;
                                font-size:11px;
                            ">
                                ${escapeHtml(marker.city ?? '')},
                                ${escapeHtml(marker.country ?? '')}
                            </div>

                            <div style="
                                display:inline-block;
                                margin-top:7px;
                                padding:4px 8px;
                                border-radius:20px;
                                background:#f0fdf4;
                                color:#15803d;
                                font-size:10px;
                                font-weight:700;
                            ">
                                ${escapeHtml(marker.location_type ?? 'Location')}
                            </div>

                            <div style="
                                margin-top:10px;
                                margin-bottom:5px;
                                font-size:12px;
                                font-weight:700;
                                color:#334155;
                            ">
                                ${Number(marker.shipment_count ?? shipments.length)}
                                Shipment terkait
                            </div>

                            ${shipmentItems}
                        </div>
                    `;
                }

                // -----------------------------------------
                // DRAW LOCATION MARKERS
                // -----------------------------------------
                mapMarkers.forEach(function (marker) {
                    const lat = Number(marker.latitude);
                    const lng = Number(marker.longitude);

                    if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
                        return;
                    }

                    const appearance = getMarkerAppearance(marker);

                    const leafletMarker = L.marker([lat, lng], {
                        icon: createMarkerIcon(
                            appearance.color,
                            appearance.symbol
                        )
                    }).addTo(map);

                    leafletMarker.bindPopup(createMarkerPopup(marker));

                    mapBounds.push([lat, lng]);
                });

                // -----------------------------------------
                // WARNA RUTE BERDASARKAN JENIS TRANSPORTASI
                // -----------------------------------------
                const routeModeColors = {
                    SEA: '#0284C7',
                    AIR: '#9333EA',
                    ROAD: '#16A34A',
                    FALLBACK: '#64748B'
                };

                function getRouteColor(mode) {
                    return routeModeColors[mode] ?? routeModeColors.FALLBACK;
                }

                // -----------------------------------------
                // POLA GARIS RUTE
                // -----------------------------------------
                function getRouteDashArray(mode) {
                    switch (mode) {
                        case 'SEA':
                            return '10, 7';

                        case 'AIR':
                            return '2, 7';

                        case 'ROAD':
                            return null;

                        default:
                            return '5, 7';
                    }
                }

                // -----------------------------------------
                // BUAT GARIS MELENGKUNG UNTUK AIR / SEA
                // Fallback visual saja, bukan jalur aktual.
                // -----------------------------------------
                function createCurvedCoordinates(points, mode, direction = 1) {
                    if (!Array.isArray(points) || points.length !== 2) {
                        return points;
                    }

                    if (mode !== 'AIR' && mode !== 'SEA') {
                        return points;
                    }

                    const start = points[0];
                    const end = points[1];

                    const latDiff = end[0] - start[0];
                    const lngDiff = end[1] - start[1];

                    const distance = Math.sqrt(
                        (latDiff * latDiff) + (lngDiff * lngDiff)
                    );

                    if (!Number.isFinite(distance) || distance === 0) {
                        return points;
                    }

                    const curveFactor = mode === 'AIR' ? 0.18 : 0.11;
                    const offset = distance * curveFactor * direction;

                    const midLat = (start[0] + end[0]) / 2;
                    const midLng = (start[1] + end[1]) / 2;

                    const control = [
                        midLat - (lngDiff / distance) * offset,
                        midLng + (latDiff / distance) * offset
                    ];

                    const curvedPoints = [];
                    const steps = 40;

                    for (let i = 0; i <= steps; i++) {
                        const t = i / steps;
                        const oneMinusT = 1 - t;

                        const lat =
                            (oneMinusT * oneMinusT * start[0]) +
                            (2 * oneMinusT * t * control[0]) +
                            (t * t * end[0]);

                        const lng =
                            (oneMinusT * oneMinusT * start[1]) +
                            (2 * oneMinusT * t * control[1]) +
                            (t * t * end[1]);

                        curvedPoints.push([lat, lng]);
                    }

                    return curvedPoints;
                }

                // -----------------------------------------
                // DRAW SHIPMENT ROUTES
                // -----------------------------------------
                mapRoutes.forEach(function (route) {

                    // -------------------------------------
                    // ROUTE SEGMENTS
                    // -------------------------------------
                    if (
                        Array.isArray(route.segments) &&
                        route.segments.length > 0
                    ) {
                        route.segments.forEach(function (segment) {
                            const coordinates =
                                segment.geometry ?? segment.fallback_coordinates;

                            if (
                                !Array.isArray(coordinates) ||
                                coordinates.length < 2
                            ) {
                                return;
                            }

                            const validCoordinates = coordinates
                                .map(function (point) {
                                    return [
                                        Number(point[0]),
                                        Number(point[1])
                                    ];
                                })
                                .filter(function (point) {
                                    return Number.isFinite(point[0]) &&
                                           Number.isFinite(point[1]) &&
                                           Math.abs(point[0]) <= 90 &&
                                           Math.abs(point[1]) <= 180;
                                });

                            if (validCoordinates.length < 2) {
                                return;
                            }

                            const mode = String(
                                segment.transport_mode ?? ''
                            ).toUpperCase();

                            const hasStoredGeometry =
                                segment.route_source === 'stored_geometry';

                            const routeColor = getRouteColor(mode);

                            let displayCoordinates = validCoordinates;

                            if (
                                !hasStoredGeometry &&
                                validCoordinates.length === 2
                            ) {
                                const direction = (
                                    String(route.tracking_number ?? '')
                                        .split('')
                                        .reduce(
                                            (sum, char) =>
                                                sum + char.charCodeAt(0),
                                            0
                                        ) % 2
                                ) === 0 ? 1 : -1;

                                displayCoordinates = createCurvedCoordinates(
                                    validCoordinates,
                                    mode,
                                    direction
                                );
                            }

                            const routeGlow = L.polyline(displayCoordinates, {
                                color: '#FFFFFF',
                                weight: 8,
                                opacity: 0.45,
                                lineCap: 'round',
                                lineJoin: 'round'
                            }).addTo(map);

                            const polyline = L.polyline(displayCoordinates, {
                                color: routeColor,
                                weight: 4.5,
                                opacity: 0.95,
                                dashArray: getRouteDashArray(mode),
                                lineCap: 'round',
                                lineJoin: 'round'
                            }).addTo(map);

                            routeGlow.bringToBack();
                            polyline.bringToFront();

                            const sourceLabel = hasStoredGeometry
                                ? 'Menggunakan geometri rute tersimpan'
                                : (
                                    mode === 'AIR' || mode === 'SEA'
                                        ? 'Lengkungan ilustratif berdasarkan titik asal dan tujuan'
                                        : 'Garis penghubung ilustratif (fallback)'
                                );

                            const distanceLabel = segment.distance_km
                                ? `<div>Jarak: ${escapeHtml(segment.distance_km)} km</div>`
                                : '';

                            polyline.bindPopup(`
                                <div style="min-width:220px">
                                    <div style="
                                        display:flex;
                                        align-items:center;
                                        gap:7px;
                                        margin-bottom:6px;
                                    ">
                                        <span style="
                                            width:10px;
                                            height:10px;
                                            display:inline-block;
                                            border-radius:50%;
                                            background:${routeColor};
                                        "></span>

                                        <strong>
                                            ${escapeHtml(route.tracking_number ?? 'Shipment')}
                                        </strong>
                                    </div>

                                    <div>
                                        Segmen ${escapeHtml(segment.sequence ?? '-')} —
                                        ${escapeHtml(mode)}
                                    </div>

                                    <div style="margin-top:4px">
                                        ${escapeHtml(segment.origin?.name ?? 'Origin')}
                                        &rarr;
                                        ${escapeHtml(segment.destination?.name ?? 'Destination')}
                                    </div>

                                    <div style="margin-top:4px">
                                        Status: ${escapeHtml(segment.status ?? '-')}
                                    </div>

                                    ${distanceLabel}

                                    <div style="
                                        margin-top:7px;
                                        font-size:11px;
                                        color:#64748b;
                                    ">
                                        ${sourceLabel}
                                    </div>
                                </div>
                            `);

                            displayCoordinates.forEach(function (point) {
                                mapBounds.push(point);
                            });
                        });

                        return;
                    }

                    // -------------------------------------
                    // LEGACY TRACKING-EVENT ROUTE FALLBACK
                    // -------------------------------------
                    if (
                        Array.isArray(route.points) &&
                        route.points.length >= 2
                    ) {
                        const points = route.points
                            .map(function (point) {
                                return [
                                    Number(point.latitude),
                                    Number(point.longitude)
                                ];
                            })
                            .filter(function (point) {
                                return Number.isFinite(point[0]) &&
                                       Number.isFinite(point[1]);
                            });

                        if (points.length >= 2) {
                            const legacyLine = L.polyline(points, {
                                color: routeModeColors.FALLBACK,
                                weight: 3.5,
                                opacity: 0.8,
                                dashArray: '5, 7',
                                lineCap: 'round'
                            }).addTo(map);

                            legacyLine.bindPopup(`
                                <strong>
                                    ${escapeHtml(route.tracking_number ?? 'Shipment')}
                                </strong>

                                <div style="font-size:11px;color:#64748b">
                                    Jalur penghubung berdasarkan tracking events.
                                </div>
                            `);

                            points.forEach(function (point) {
                                mapBounds.push(point);
                            });
                        }
                    }
                });

                // -----------------------------------------
                // MAP AUTO ZOOM
                // -----------------------------------------
                if (mapBounds.length > 0) {
                    map.fitBounds(mapBounds, {
                        padding: [35, 35],
                        maxZoom: 8
                    });
                }
            });
        </script>
    @endpush
</x-app-layout>
