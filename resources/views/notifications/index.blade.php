
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Notification Center
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Pusat informasi dan pemberitahuan aktivitas shipment RM Trace.
                </p>
            </div>

            @if($unreadCount > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="M5 13l4 4L19 7"/>
                        </svg>
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Flash Message --}}
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                Total Notifikasi
                            </p>
                            <h3 class="text-3xl font-bold text-slate-800 mt-2">
                                {{ number_format($totalNotifications) }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-sky-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-sky-600" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                Belum Dibaca
                            </p>
                            <h3 class="text-3xl font-bold text-emerald-600 mt-2">
                                {{ number_format($unreadCount) }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Notification List --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                <div class="px-6 py-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            Daftar Notifikasi
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Informasi terbaru mengenai aktivitas pengiriman.
                        </p>
                    </div>

                    <span class="text-sm text-slate-500">
                        {{ $notifications->total() }} notifikasi
                    </span>
                </div>

                @forelse($notifications as $notification)
                    @php
                        $type = strtolower($notification->type ?? '');

                        $iconColor = match(true) {
                            str_contains($type, 'delay') => 'bg-amber-100 text-amber-600',
                            str_contains($type, 'exception'),
                            str_contains($type, 'customs') => 'bg-red-100 text-red-600',
                            str_contains($type, 'delivered') => 'bg-emerald-100 text-emerald-600',
                            str_contains($type, 'status') => 'bg-sky-100 text-sky-600',
                            default => 'bg-slate-100 text-slate-600',
                        };
                    @endphp

                    <div class="px-6 py-5 border-b border-slate-100 hover:bg-slate-50 transition
                        {{ $notification->read_at ? 'bg-white' : 'bg-sky-50/50' }}">

                        <div class="flex flex-col sm:flex-row gap-4">

                            {{-- Icon --}}
                            <div class="w-12 h-12 shrink-0 rounded-xl {{ $iconColor }} flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                            </div>

                            {{-- Content --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="font-bold text-slate-800">
                                        {{ $notification->title }}
                                    </h4>

                                    @if(!$notification->read_at)
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-700">
                                            Baru
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">
                                            Dibaca
                                        </span>
                                    @endif
                                </div>

                                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                                    {{ $notification->message }}
                                </p>

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-3 text-xs text-slate-500">
                                    <span>
                                        {{ $notification->created_at?->format('d M Y, H:i') }}
                                    </span>

                                    @if($notification->shipment)
                                        <span>
                                            Tracking:
                                            <span class="font-semibold text-sky-700">
                                                {{ $notification->shipment->tracking_number }}
                                            </span>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex flex-wrap items-center gap-2 sm:justify-end">

                                {{-- Lihat Shipment --}}
                                @if($notification->shipment)
                                    @if(auth()->user()->role === 'customer')
                                        <a href="{{ route('customer.shipments.show', $notification->shipment->id) }}"
                                            class="inline-flex items-center px-3 py-2 rounded-lg bg-sky-50 text-sky-700 text-xs font-semibold hover:bg-sky-100 transition">
                                            Lihat Shipment
                                        </a>
                                    @else
                                        <a href="{{ route('shipments.show', $notification->shipment->id) }}"
                                            class="inline-flex items-center px-3 py-2 rounded-lg bg-sky-50 text-sky-700 text-xs font-semibold hover:bg-sky-100 transition">
                                            Lihat Shipment
                                        </a>
                                    @endif
                                @endif

                                {{-- Tandai Dibaca --}}
                                @if(!$notification->read_at)
                                    <form action="{{ route('notifications.read', $notification->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="inline-flex items-center px-3 py-2 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-semibold hover:bg-emerald-100 transition">
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @endif

                            </div>

                        </div>
                    </div>

                @empty
                    <div class="px-6 py-16 text-center">
                        <div class="w-16 h-16 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center">
                            <svg class="w-8 h-8 text-slate-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </div>

                        <h3 class="text-lg font-bold text-slate-700 mt-4">
                            Belum Ada Notifikasi
                        </h3>

                        <p class="text-sm text-slate-500 mt-2">
                            Notifikasi aktivitas shipment akan muncul di halaman ini.
                        </p>
                    </div>
                @endforelse

                {{-- Pagination --}}
                @if($notifications->hasPages())
                    <div class="px-6 py-5 border-t border-slate-100">
                        {{ $notifications->links() }}
                    </div>
                @endif

            </div>

        </div>
    </div>
</x-app-layout>
