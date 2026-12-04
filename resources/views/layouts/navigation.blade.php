
@php
    $user = Auth::user();

    $isCustomer = $user->role === 'customer';
    $isAdmin = $user->role === 'admin';
    $isOperator = $user->role === 'logistics_operator';

    // Dashboard berdasarkan role pengguna
    $dashboardRoute = match ($user->role) {
        'admin' => 'admin.dashboard',
        'logistics_operator' => 'operator.dashboard',
        'customer' => 'customer.dashboard',
        default => 'dashboard',
    };

    // Menghitung notifikasi yang belum dibaca
    $unreadNotificationCount = $user
        ->shipmentNotifications()
        ->whereNull('read_at')
        ->count();

    // Standar warna navigasi RM Trace
    $activeMenu = 'bg-gradient-to-r from-green-600 via-teal-500 to-sky-500 text-white shadow-lg';
    $inactiveMenu = 'text-slate-300 hover:bg-slate-800 hover:text-white';
@endphp

<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-[1200] w-72 max-w-[85vw] lg:w-64 lg:static lg:translate-x-0 lg:h-screen bg-slate-900 text-white flex flex-col shrink-0 overflow-hidden transition-transform duration-200 ease-in-out shadow-2xl lg:shadow-none"
>

    <!-- Logo: Tetap di Atas -->
    <div class="flex-none px-5 py-6 lg:px-6 lg:py-7 border-b border-slate-700 flex items-center justify-between gap-3">
        <a href="{{ route($dashboardRoute) }}" class="flex items-center gap-3 min-w-0">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-green-500 to-sky-400 flex items-center justify-center text-xl font-bold shrink-0">
                RM
            </div>

            <div class="min-w-0">
                <h1 class="text-xl font-bold tracking-wide truncate">RM Trace</h1>
                <p class="text-xs text-slate-400 truncate">Logistics Management</p>
            </div>
        </a>

        <button
            type="button"
            @click="sidebarOpen = false"
            class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white shrink-0 transition"
            aria-label="Tutup menu navigasi"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Navigation: Scroll Mandiri -->
    <nav class="flex-1 min-h-0 overflow-y-auto overflow-x-hidden px-4 py-6 space-y-2 custom-scrollbar">

        <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
            Main Menu
        </p>

        <!-- Dashboard -->
        <a href="{{ route($dashboardRoute) }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition
           {{ request()->routeIs('dashboard', 'admin.dashboard', 'operator.dashboard', 'customer.dashboard') ? $activeMenu : $inactiveMenu }}">

            <span>▦</span>
            <span class="font-medium text-sm">Dashboard</span>
        </a>

        <!-- Notifications -->
        <a href="{{ route('notifications.index') }}"
           class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl transition
           {{ request()->routeIs('notifications.*') ? $activeMenu : $inactiveMenu }}">

            <span class="flex items-center gap-3">
                <span class="text-lg">🔔</span>
                <span class="font-medium text-sm">Notifications</span>
            </span>

            @if($unreadNotificationCount > 0)
                <span class="min-w-5 h-5 px-1.5 rounded-full bg-red-500 text-white text-xs font-bold flex items-center justify-center">
                    {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                </span>
            @endif
        </a>

        <!-- Menu Admin dan Logistics Operator -->
        @unless($isCustomer)

            <!-- Shipments -->
            <a href="{{ route('shipments.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('shipments.index', 'shipments.show', 'shipments.edit') ? $activeMenu : $inactiveMenu }}">
                <span>📦</span>
                <span class="font-medium text-sm">Shipments</span>
            </a>

            <!-- Tracking -->
            <a href="{{ route('tracking.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('tracking.*') ? $activeMenu : $inactiveMenu }}">
                <span>📍</span>
                <span class="font-medium text-sm">Tracking</span>
            </a>

            <!-- Shipment Exceptions -->
            <a href="{{ route('shipment-exceptions.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('shipment-exceptions.*') ? $activeMenu : $inactiveMenu }}">
                <span>⚠️</span>
                <span class="font-medium text-sm">Shipment Exceptions</span>
            </a>

            <!-- Shipment Map -->
            <a href="{{ route('shipment-map.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('shipment-map.*') ? $activeMenu : $inactiveMenu }}">
                <span>🗺️</span>
                <span class="font-medium text-sm">Shipment Map</span>
            </a>

            <!-- Carriers -->
            <a href="{{ route('carriers.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('carriers.*') ? $activeMenu : $inactiveMenu }}">
                <span>🚚</span>
                <span class="font-medium text-sm">Carriers</span>
            </a>

            <!-- Locations -->
            <a href="{{ url('/locations') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->is('locations*') ? $activeMenu : $inactiveMenu }}">
                <span>📍</span>
                <span class="font-medium text-sm">Locations</span>
            </a>

            <!-- Create Shipment -->
            <a href="{{ route('shipments.create') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('shipments.create') ? $activeMenu : $inactiveMenu }}">
                <span>➕</span>
                <span class="font-medium text-sm">Create Shipment</span>
            </a>

            <!-- Reports & Analytics -->
            <a href="{{ route('reports.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('reports.*') ? $activeMenu : $inactiveMenu }}">
                <span>📊</span>
                <span class="font-medium text-sm">Reports & Analytics</span>
            </a>

            <!-- Audit Log -->
            @if($isAdmin || $isOperator)
                <a href="{{ route('audit-logs.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                   {{ request()->routeIs('audit-logs.*') ? $activeMenu : $inactiveMenu }}">
                    <span>📋</span>
                    <span class="font-medium text-sm">Audit Log</span>
                </a>
            @endif

        @endunless

        <!-- Administrator Menu -->
        @if($isAdmin)

            <div class="pt-6">
                <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Administration
                </p>

                <!-- User Management -->
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                   {{ request()->routeIs('admin.users.*') ? $activeMenu : $inactiveMenu }}">
                    <span class="text-lg">👥</span>
                    <span class="font-medium text-sm">User Management</span>
                </a>
            </div>

        @endif

        <!-- Account -->
        <div class="pt-6">
            <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                Account
            </p>

            <!-- My Profile -->
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('profile.*') ? $activeMenu : $inactiveMenu }}">
                <span>👤</span>
                <span class="font-medium text-sm">My Profile</span>
            </a>
        </div>

    </nav>

    <!-- User Information: Tetap di Bawah -->
    <div class="flex-none p-4 border-t border-slate-700 bg-slate-900">

        <div class="flex items-center gap-3 mb-4 px-2">
            <div class="w-10 h-10 rounded-full bg-sky-500 flex items-center justify-center font-bold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            <div class="min-w-0">
                <p class="text-sm font-semibold truncate">
                    {{ $user->name }}
                </p>

                <p class="text-xs text-slate-400 truncate">
                    {{ $user->role }}
                </p>
            </div>
        </div>

        <!-- Log Out -->
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-300 hover:bg-red-500/10 transition text-sm">
            <span>↪</span>
            <span class="font-medium">Log Out</span>
        </a>

        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
            @csrf
        </form>

    </div>

</aside>
