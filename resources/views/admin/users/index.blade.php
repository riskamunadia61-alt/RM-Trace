
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    User Management
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola akun, role, dan status pengguna RM Trace.
                </p>
            </div>

            <a href="{{ route('admin.users.create') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-green-600 to-sky-500 text-white font-semibold shadow-md hover:shadow-lg hover:brightness-105 transition">
                <span class="text-lg">＋</span>
                Tambah Pengguna
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Notifikasi --}}
            @if(session('success'))
                <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-6 gap-4">

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Total Pengguna</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">
                        {{ number_format($statistics['total']) }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-2">Seluruh akun terdaftar</p>
                </div>

                <div class="bg-white rounded-2xl border border-green-200 p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Akun Aktif</p>
                    <h3 class="text-3xl font-bold text-green-600 mt-2">
                        {{ number_format($statistics['active']) }}
                    </h3>
                    <p class="text-xs text-green-600 mt-2">Dapat menggunakan aplikasi</p>
                </div>

                <div class="bg-white rounded-2xl border border-red-200 p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Akun Nonaktif</p>
                    <h3 class="text-3xl font-bold text-red-500 mt-2">
                        {{ number_format($statistics['inactive']) }}
                    </h3>
                    <p class="text-xs text-red-500 mt-2">Tidak aktif</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Administrator</p>
                    <h3 class="text-3xl font-bold text-violet-600 mt-2">
                        {{ number_format($statistics['admins']) }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-2">Pengelola sistem</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Logistics Operator</p>
                    <h3 class="text-3xl font-bold text-sky-600 mt-2">
                        {{ number_format($statistics['operators']) }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-2">Pengelola pengiriman</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Customer</p>
                    <h3 class="text-3xl font-bold text-amber-600 mt-2">
                        {{ number_format($statistics['customers']) }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-2">Pengguna pelanggan</p>
                </div>

            </div>

            {{-- Filter dan Pencarian --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">

                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-5">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            Daftar Pengguna
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Informasi seluruh akun yang terdaftar di RM Trace.
                        </p>
                    </div>

                    <div class="text-sm text-slate-500">
                        Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}
                        dari {{ $users->total() }} pengguna
                    </div>
                </div>

                <form action="{{ route('admin.users.index') }}" method="GET"
                    class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3">

                    <div class="xl:col-span-2">
                        <input type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama atau email pengguna..."
                            class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                    </div>

                    <div>
                        <select name="role"
                            class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                            <option value="">Semua Role</option>
                            <option value="admin" @selected(request('role') === 'admin')>
                                Administrator
                            </option>
                            <option value="logistics_operator" @selected(request('role') === 'logistics_operator')>
                                Logistics Operator
                            </option>
                            <option value="customer" @selected(request('role') === 'customer')>
                                Customer
                            </option>
                        </select>
                    </div>

                    <div>
                        <select name="status"
                            class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                            <option value="">Semua Status</option>
                            <option value="active" @selected(request('status') === 'active')>
                                Aktif
                            </option>
                            <option value="inactive" @selected(request('status') === 'inactive')>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                    <div class="md:col-span-2 xl:col-span-4 flex flex-wrap gap-2">
                        <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-green-600 text-white font-semibold hover:bg-green-700 transition">
                            Cari Pengguna
                        </button>

                        <a href="{{ route('admin.users.index') }}"
                            class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-600 font-semibold hover:bg-slate-200 transition">
                            Reset Filter
                        </a>
                    </div>

                </form>
            </div>

            {{-- Tabel Pengguna --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">

                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                    Pengguna
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                    Role
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                    Status Akun
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">
                                    Tanggal Bergabung
                                </th>

                                <th class="px-6 py-4 text-center text-xs font-bold text-slate-500 uppercase">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse($users as $user)

                                <tr class="hover:bg-slate-50 transition">

                                    {{-- Informasi Pengguna --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">

                                            <div class="w-11 h-11 rounded-full bg-gradient-to-br from-green-500 to-sky-500 flex items-center justify-center text-white font-bold text-lg shrink-0">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>

                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-800">
                                                    {{ $user->name }}
                                                </p>

                                                <p class="text-sm text-slate-500 break-all">
                                                    {{ $user->email }}
                                                </p>

                                                @if($user->id === auth()->id())
                                                    <span class="text-xs font-semibold text-green-600">
                                                        Akun Anda
                                                    </span>
                                                @endif
                                            </div>

                                        </div>
                                    </td>

                                    {{-- Role --}}
                                    <td class="px-6 py-4 whitespace-nowrap">

                                        @if($user->role === 'admin')
                                            <span class="px-3 py-1.5 rounded-full bg-violet-100 text-violet-700 text-xs font-bold">
                                                Administrator
                                            </span>
                                        @elseif($user->role === 'logistics_operator')
                                            <span class="px-3 py-1.5 rounded-full bg-sky-100 text-sky-700 text-xs font-bold">
                                                Logistics Operator
                                            </span>
                                        @else
                                            <span class="px-3 py-1.5 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">
                                                Customer
                                            </span>
                                        @endif

                                    </td>

                                    {{-- Status --}}
                                    <td class="px-6 py-4 whitespace-nowrap">

                                        @if($user->is_active)
                                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                                                <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                                Nonaktif
                                            </span>
                                        @endif

                                    </td>

                                    {{-- Tanggal Bergabung --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm font-medium text-slate-700">
                                            {{ $user->created_at?->format('d M Y') ?? '-' }}
                                        </p>
                                        <p class="text-xs text-slate-400">
                                            {{ $user->created_at?->format('H:i') ?? '' }}
                                        </p>
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">

                                            <a href="{{ route('admin.users.edit', $user) }}"
                                                class="px-3 py-2 rounded-lg bg-sky-50 text-sky-700 text-xs font-bold hover:bg-sky-100 transition">
                                                Edit
                                            </a>

                                            @if($user->id !== auth()->id())
                                                <form action="{{ route('admin.users.destroy', $user) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="px-3 py-2 rounded-lg bg-red-50 text-red-600 text-xs font-bold hover:bg-red-100 transition">
                                                        Hapus
                                                    </button>

                                                </form>
                                            @endif

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="px-6 py-14 text-center">

                                        <div class="text-4xl mb-3">👥</div>

                                        <h4 class="font-bold text-slate-700">
                                            Pengguna Tidak Ditemukan
                                        </h4>

                                        <p class="text-sm text-slate-500 mt-1">
                                            Belum ada pengguna yang sesuai dengan pencarian atau filter.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                @if($users->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100">
                        {{ $users->links() }}
                    </div>
                @endif

            </div>

            {{-- Informasi --}}
            <div class="bg-gradient-to-r from-green-50 to-sky-50 border border-green-100 rounded-2xl p-5">
                <div class="flex items-start gap-3">
                    <div class="text-xl">🛡️</div>

                    <div>
                        <h4 class="font-bold text-slate-800">
                            Keamanan Pengelolaan Pengguna
                        </h4>

                        <p class="text-sm text-slate-600 mt-1">
                            Halaman ini hanya dapat diakses oleh Administrator.
                            Setiap pengguna memiliki role dan status akun yang digunakan
                            untuk mengatur hak akses terhadap sistem RM Trace.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

</x-app-layout>
