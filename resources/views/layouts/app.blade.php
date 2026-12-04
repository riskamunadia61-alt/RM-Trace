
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
        /* Leaflet */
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

        /* Layout utama */
        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
            overflow: hidden;
        }

        /* Sidebar: tersembunyi secara default di HP */
        .rm-sidebar {
            transform: translateX(-100%);
            transition: transform 200ms ease-in-out;
        }

        /* Sidebar terbuka ketika tombol menu ditekan */
        .rm-sidebar.sidebar-open {
            transform: translateX(0);
        }

        /* Sidebar tetap terbuka di desktop */
        @media (min-width: 1024px) {
            .rm-sidebar {
                transform: translateX(0) !important;
            }
        }

        /* Scrollbar */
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

        [x-cloak] {
            display: none !important;
        }

        /* Mencegah elemen melewati lebar layar HP */
        * {
            box-sizing: border-box;
        }
    </style>

    @stack('styles')
</head>

<body class="font-sans antialiased bg-sky-50">

    <!-- Layout Utama -->
    <div
        x-data="{ sidebarOpen: false }"
        @keydown.escape.window="sidebarOpen = false"
        class="flex h-dvh w-full overflow-hidden"
    >

        <!-- Overlay Sidebar Mobile -->
        <div
            x-cloak
            x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] z-[1100] lg:hidden"
            aria-hidden="true"
        ></div>

        <!-- Sidebar -->
        @include('layouts.navigation')

        <!-- Area Konten -->
        <div class="flex-1 min-w-0 min-h-0 flex flex-col overflow-hidden">

            <!-- Top Header -->
            <header class="flex-none bg-white border-b border-sky-100 px-3 py-3 sm:px-6 sm:py-5 shadow-sm z-10">

                <div class="flex items-center justify-between gap-3">

                    <!-- Tombol Menu dan Judul -->
                    <div class="flex items-center gap-3 flex-1 min-w-0">

                        <button
                            type="button"
                            @click="sidebarOpen = true"
                            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 hover:text-slate-900 shrink-0 transition"
                            aria-label="Buka menu navigasi"
                            aria-controls="rm-sidebar"
                        >
                            <svg
                                class="w-6 h-6"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                            </svg>
                        </button>

                        <div class="flex-1 min-w-0">
                            @isset($header)
                                {{ $header }}
                            @else
                                <h2 class="text-lg sm:text-xl font-bold text-slate-800 truncate">
                                    RM Trace
                                </h2>
                            @endisset
                        </div>

                    </div>

                    <!-- User Information -->
                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">

                        <div class="hidden sm:block text-right">
                            <p class="text-sm font-semibold text-slate-700">
                                {{ Auth::user()->name }}
                            </p>

                            <p class="text-xs text-slate-400">
                                {{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}
                            </p>
                        </div>

                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-green-100 text-green-700 flex items-center justify-center font-bold text-sm sm:text-base">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>

                    </div>

                </div>

            </header>

            <!-- Page Content -->
            <main class="flex-1 min-h-0 min-w-0 overflow-y-auto overflow-x-auto custom-scrollbar bg-gradient-to-br from-sky-50 via-white to-green-50">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="flex-none bg-white border-t border-sky-100 px-3 py-3 sm:px-6 sm:py-4">
                <p class="text-center text-xs text-slate-400">
                    © {{ date('Y') }} RM Trace — Global Logistics Tracking System
                </p>
            </footer>

        </div>

    </div>

    @stack('scripts')

</body>
</html>
