
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Audit Log
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Pantau dan telusuri seluruh aktivitas pengguna di RM Trace.
                </p>
            </div>

            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                Activity Monitoring
            </div>
        </div>
    </x-slot>

    <div class="w-full px-4 sm:px-6 lg:px-8 py-6 space-y-6">

        {{-- RINGKASAN --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500 font-medium">
                            Total Aktivitas
                        </p>
                        <h3 class="text-3xl font-bold text-slate-800 mt-2">
                            {{ number_format($totalActivities) }}
                        </h3>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-sky-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-sky-600" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                </div>
                <p class="text-xs text-slate-400 mt-4">
                    Seluruh aktivitas yang tercatat
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500 font-medium">
                            Aktivitas Hari Ini
                        </p>
                        <h3 class="text-3xl font-bold text-emerald-600 mt-2">
                            {{ number_format($todayActivities) }}
                        </h3>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-600" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-xs text-slate-400 mt-4">
                    Aktivitas yang dilakukan hari ini
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm sm:col-span-2 xl:col-span-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500 font-medium">
                            Pengguna Aktif dalam Log
                        </p>
                        <h3 class="text-3xl font-bold text-sky-600 mt-2">
                            {{ number_format($totalUsers) }}
                        </h3>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 015-3.87M16 3.13a4 4 0 010 7.75M8 3.13a4 4 0 000 7.75M12 14a4 4 0 100-8 4 4 0 000 8z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-xs text-slate-400 mt-4">
                    Pengguna yang tercatat melakukan aktivitas
                </p>
            </div>

        </div>

        {{-- FILTER DAN PENCARIAN --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-5">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">
                        Riwayat Aktivitas
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Cari dan filter catatan aktivitas sistem.
                    </p>
                </div>

                <a href="{{ route('audit-logs.index') }}"
                   class="inline-flex items-center justify-center px-4 py-2 rounded-xl
                          border border-slate-200 text-slate-600 hover:bg-slate-50
                          text-sm font-semibold transition">
                    Reset Filter
                </a>
            </div>

            <form method="GET" action="{{ route('audit-logs.index') }}"
                  class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-6 gap-3">

                <div class="sm:col-span-2 xl:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-2">
                        Pencarian
                    </label>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Nama, aktivitas, ID data..."
                           class="w-full rounded-xl border-slate-200 text-sm
                                  focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-2">
                        Jenis Aktivitas
                    </label>
                    <select name="action"
                            class="w-full rounded-xl border-slate-200 text-sm
                                   focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">Semua Aktivitas</option>
                        <option value="CREATE" @selected(request('action') === 'CREATE')>
                            Create
                        </option>
                        <option value="UPDATE" @selected(request('action') === 'UPDATE')>
                            Update
                        </option>
                        <option value="DELETE" @selected(request('action') === 'DELETE')>
                            Delete
                        </option>
                        <option value="STATUS_UPDATE" @selected(request('action') === 'STATUS_UPDATE')>
                            Status Update
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-2">
                        Pengguna
                    </label>
                    <select name="user_id"
                            class="w-full rounded-xl border-slate-200 text-sm
                                   focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">Semua Pengguna</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                                @selected((string) request('user_id') === (string) $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-2">
                        Dari Tanggal
                    </label>
                    <input type="date"
                           name="date_from"
                           value="{{ request('date_from') }}"
                           class="w-full rounded-xl border-slate-200 text-sm
                                  focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-2">
                        Sampai Tanggal
                    </label>
                    <input type="date"
                           name="date_to"
                           value="{{ request('date_to') }}"
                           class="w-full rounded-xl border-slate-200 text-sm
                                  focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div class="sm:col-span-2 xl:col-span-6 flex justify-end">
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-6 py-2.5
                                   rounded-xl bg-gradient-to-r from-emerald-600 to-sky-600
                                   text-white text-sm font-bold shadow-sm
                                   hover:from-emerald-700 hover:to-sky-700 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M21 21l-5-5m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Terapkan Filter
                    </button>
                </div>

            </form>
        </div>

        {{-- TABEL AUDIT LOG --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="px-5 py-5 border-b border-slate-100">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            Catatan Aktivitas Sistem
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Daftar aktivitas yang tercatat di RM Trace.
                        </p>
                    </div>

                    <span class="text-xs font-semibold px-3 py-1.5 rounded-full
                                 bg-emerald-50 text-emerald-700">
                        {{ $auditLogs->total() }} Catatan
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">

                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                Pengguna
                            </th>
                            <th class="px-5 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                Aktivitas
                            </th>
                            <th class="px-5 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                Data
                            </th>
                            <th class="px-5 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                Deskripsi
                            </th>
                            <th class="px-5 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                Waktu
                            </th>
                            <th class="px-5 py-4 text-center text-xs font-bold text-slate-500 uppercase">
                                Detail
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($auditLogs as $log)

                            <tr class="hover:bg-slate-50/80 transition">

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br
                                                    from-emerald-100 to-sky-100
                                                    flex items-center justify-center
                                                    text-sm font-bold text-emerald-700">
                                            {{ strtoupper(substr($log->user?->name ?? 'S', 0, 1)) }}
                                        </div>

                                        <div>
                                            <p class="text-sm font-semibold text-slate-800">
                                                {{ $log->user?->name ?? 'Pengguna Dihapus' }}
                                            </p>
                                            <p class="text-xs text-slate-400">
                                                {{ $log->user?->email ?? 'Tidak tersedia' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    @php
                                        $actionStyles = [
                                            'CREATE' => 'bg-emerald-100 text-emerald-700',
                                            'UPDATE' => 'bg-sky-100 text-sky-700',
                                            'DELETE' => 'bg-rose-100 text-rose-700',
                                            'STATUS_UPDATE' => 'bg-amber-100 text-amber-700',
                                        ];

                                        $actionLabels = [
                                            'CREATE' => 'Create',
                                            'UPDATE' => 'Update',
                                            'DELETE' => 'Delete',
                                            'STATUS_UPDATE' => 'Status Update',
                                        ];

                                        $actionClass = $actionStyles[$log->action]
                                            ?? 'bg-slate-100 text-slate-600';
                                    @endphp

                                    <span class="inline-flex px-3 py-1 rounded-full
                                                 text-xs font-bold {{ $actionClass }}">
                                        {{ $actionLabels[$log->action] ?? $log->action }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="text-sm font-semibold text-slate-700">
                                        {{ ucfirst(str_replace('_', ' ', $log->table_name)) }}
                                    </p>
                                    <p class="text-xs text-slate-400 mt-1">
                                        ID: {{ $log->record_id ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 min-w-[220px]">
                                    <p class="text-sm text-slate-600">
                                        {{ $log->description ?? 'Tidak ada deskripsi' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="text-sm font-medium text-slate-700">
                                        {{ $log->created_at?->format('d M Y') }}
                                    </p>
                                    <p class="text-xs text-slate-400 mt-1">
                                        {{ $log->created_at?->format('H:i:s') }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <a href="{{ route('audit-logs.show', $log->id) }}"
                                       class="inline-flex items-center justify-center gap-1.5
                                              px-3 py-2 rounded-lg bg-sky-50
                                              text-sky-700 hover:bg-sky-100
                                              text-xs font-bold transition">
                                        Lihat
                                        <svg class="w-3.5 h-3.5" fill="none"
                                             stroke="currentColor" viewBox="0 0 24 24">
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
                                <td colspan="6" class="px-5 py-16 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 rounded-2xl bg-slate-100
                                                    flex items-center justify-center mb-4">
                                            <svg class="w-8 h-8 text-slate-400"
                                                 fill="none" stroke="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="1.7"
                                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z"/>
                                            </svg>
                                        </div>

                                        <h4 class="text-base font-bold text-slate-700">
                                            Belum Ada Aktivitas
                                        </h4>

                                        <p class="text-sm text-slate-400 mt-1 max-w-md">
                                            Belum ada catatan aktivitas yang sesuai
                                            dengan pencarian atau filter.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($auditLogs->hasPages())
                <div class="px-5 py-4 border-t border-slate-100">
                    {{ $auditLogs->links() }}
                </div>
            @endif

        </div>

        {{-- INFORMASI --}}
        <div class="rounded-2xl border border-sky-100 bg-sky-50 p-4">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-sky-600 mt-0.5 shrink-0"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                </svg>

                <div>
                    <p class="text-sm font-bold text-sky-800">
                        Informasi Audit Log
                    </p>
                    <p class="text-xs text-sky-700 mt-1 leading-relaxed">
                        Audit Log digunakan untuk mencatat aktivitas penting
                        pengguna, termasuk pembuatan, perubahan, penghapusan,
                        dan perubahan status data. Catatan ini membantu menjaga
                        transparansi serta memudahkan pemeriksaan aktivitas sistem.
                    </p>
                </div>
            </div>
        </div>

    </div>

</x-app-layout>
