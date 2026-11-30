
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>RM Trace | Logistics Management</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link
        href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap"
        rel="stylesheet"
    />

    <!-- CSS dan JavaScript utama Laravel -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /*
         * Mencegah konflik Tailwind dan Leaflet.
         */
        .leaflet-container img,
        .leaflet-container .leaflet-tile {
            max-width: none !important;
            max-height: none !important;
        }

        .leaflet-container {
            overflow: hidden;
            background: #e2e8f0;
        }

        .leaflet-container.leaflet-grab {
            cursor: grab;
        }

        .leaflet-container.leaflet-dragging {
            cursor: grabbing;
        }

        .leaflet-control-container {
            z-index: 800;
        }

        /*
         * Mencegah halaman utama ikut bergerak.
         */
        html,
        body {
            height: 100%;
            margin: 0;
            overflow: hidden;
        }

        /*
         * Scrollbar sidebar dan konten.
         */
        .custom-scrollbar {
            scrollbar-width: thin;
            scrollbar-color: #64748b transparent;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #64748b;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
    </style>

    @stack('styles')
</head>

<body class="font-sans antialiased bg-sky-50">

    <!-- Layout Utama -->
    <div class="flex h-screen w-full overflow-hidden">

        <!-- Sidebar -->
        @include('layouts.navigation')

        <!-- Area Konten -->
        <div class="flex-1 min-w-0 min-h-0 flex flex-col overflow-hidden">

            <!-- Top Header -->
            <header class="flex-none bg-white border-b border-sky-100 px-6 py-5 shadow-sm z-10">
                <div class="flex items-center justify-between gap-4">

                    <div>
                        @isset($header)
                            {{ $header }}
                        @else
                            <h2 class="text-xl font-bold text-slate-800">
                                RM Trace
                            </h2>
                        @endisset
                    </div>

                    <!-- User Information -->
                    <div class="hidden sm:flex items-center gap-3">
                        <div class="text-right">
                            <p class="text-sm font-semibold text-slate-700">
                                {{ Auth::user()->name }}
                            </p>

                            <p class="text-xs text-slate-400">
                                {{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}
                            </p>
                        </div>

                        <div class="w-10 h-10 rounded-full bg-green-100 text-green-700 flex items-center justify-center font-bold">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>

                </div>
            </header>

            <!-- Page Content: Scroll Terpisah -->
            <main class="flex-1 min-h-0 overflow-y-auto custom-scrollbar bg-gradient-to-br from-sky-50 via-white to-green-50">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="flex-none bg-white border-t border-sky-100 px-6 py-4">
                <p class="text-center text-xs text-slate-400">
                    © {{ date('Y') }} RM Trace — Global Logistics Tracking System
                </p>
            </footer>

        </div>

    </div>

    @stack('scripts')

</body>
</html>
