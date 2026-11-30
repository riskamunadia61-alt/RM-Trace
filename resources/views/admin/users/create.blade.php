
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Tambah Pengguna
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Daftarkan akun baru ke dalam sistem RM Trace.
                </p>
            </div>

            <a href="{{ route('admin.users.index') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200 transition">
                ← Kembali ke Daftar Pengguna
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="w-full mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                {{-- Form Tambah Pengguna --}}
                <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                    <div class="bg-gradient-to-r from-green-600 to-sky-500 px-6 py-5">
                        <h3 class="text-lg font-bold text-white">
                            Informasi Akun Pengguna
                        </h3>
                        <p class="text-sm text-green-50 mt-1">
                            Lengkapi informasi untuk membuat akun baru.
                        </p>
                    </div>

                    <form action="{{ route('admin.users.store') }}" method="POST"
                        class="p-6 space-y-6">

                        @csrf

                        {{-- Nama --}}
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>

                            <input type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                required
                                maxlength="255"
                                autocomplete="name"
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                            @error('name')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                                Alamat Email <span class="text-red-500">*</span>
                            </label>

                            <input type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="contoh@email.com"
                                required
                                maxlength="255"
                                autocomplete="email"
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                            @error('email')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Role --}}
                        <div>
                            <label for="role" class="block text-sm font-semibold text-slate-700 mb-2">
                                Role Pengguna <span class="text-red-500">*</span>
                            </label>

                            <select id="role"
                                name="role"
                                required
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                <option value="">Pilih Role Pengguna</option>

                                <option value="admin" @selected(old('role') === 'admin')>
                                    Administrator
                                </option>

                                <option value="logistics_operator" @selected(old('role') === 'logistics_operator')>
                                    Logistics Operator
                                </option>

                                <option value="customer" @selected(old('role') === 'customer')>
                                    Customer
                                </option>

                            </select>

                            @error('role')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror

                            <p class="text-xs text-slate-400 mt-2">
                                Role menentukan hak akses pengguna di dalam RM Trace.
                            </p>
                        </div>

                        {{-- Password --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Password <span class="text-red-500">*</span>
                                </label>

                                <input type="password"
                                    id="password"
                                    name="password"
                                    required
                                    minlength="8"
                                    autocomplete="new-password"
                                    placeholder="Minimal 8 karakter"
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                @error('password')
                                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Konfirmasi Password <span class="text-red-500">*</span>
                                </label>

                                <input type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    required
                                    minlength="8"
                                    autocomplete="new-password"
                                    placeholder="Ulangi password"
                                    class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                            </div>

                        </div>

                        {{-- Status Akun --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-3">
                                Status Akun <span class="text-red-500">*</span>
                            </label>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                                <label class="flex items-center gap-3 p-4 rounded-xl border border-green-200 bg-green-50 cursor-pointer">
                                    <input type="radio"
                                        name="is_active"
                                        value="1"
                                        @checked(old('is_active', '1') === '1')
                                        required
                                        class="text-green-600 focus:ring-green-500">

                                    <div>
                                        <p class="font-semibold text-green-700">Aktif</p>
                                        <p class="text-xs text-green-600">
                                            Pengguna dapat menggunakan akun.
                                        </p>
                                    </div>
                                </label>

                                <label class="flex items-center gap-3 p-4 rounded-xl border border-red-200 bg-red-50 cursor-pointer">
                                    <input type="radio"
                                        name="is_active"
                                        value="0"
                                        @checked(old('is_active') === '0')
                                        required
                                        class="text-red-600 focus:ring-red-500">

                                    <div>
                                        <p class="font-semibold text-red-700">Nonaktif</p>
                                        <p class="text-xs text-red-600">
                                            Akun dibuat dalam keadaan nonaktif.
                                        </p>
                                    </div>
                                </label>

                            </div>

                            @error('is_active')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tombol --}}
                        <div class="flex flex-col sm:flex-row justify-end gap-3 pt-5 border-t border-slate-100">

                            <a href="{{ route('admin.users.index') }}"
                                class="px-6 py-3 rounded-xl bg-slate-100 text-slate-700 text-center font-semibold hover:bg-slate-200 transition">
                                Batal
                            </a>

                            <button type="submit"
                                class="px-6 py-3 rounded-xl bg-gradient-to-r from-green-600 to-sky-500 text-white font-semibold shadow-md hover:shadow-lg hover:brightness-105 transition">
                                Simpan Pengguna
                            </button>

                        </div>

                    </form>
                </div>

                {{-- Informasi Role --}}
                <div class="space-y-5">

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                        <h3 class="font-bold text-slate-800 mb-4">
                            Informasi Role
                        </h3>

                        <div class="space-y-4">

                            <div class="flex gap-3">
                                <div class="w-10 h-10 rounded-xl bg-violet-100 flex items-center justify-center text-violet-600 shrink-0">
                                    <span class="font-bold">A</span>
                                </div>

                                <div>
                                    <p class="font-semibold text-slate-800">
                                        Administrator
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Mengelola pengguna dan seluruh operasional sistem sesuai hak akses administrator.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-3">
                                <div class="w-10 h-10 rounded-xl bg-sky-100 flex items-center justify-center text-sky-600 shrink-0">
                                    <span class="font-bold">O</span>
                                </div>

                                <div>
                                    <p class="font-semibold text-slate-800">
                                        Logistics Operator
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Mengelola shipment, tracking, carrier, location, dan exception.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-3">
                                <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600 shrink-0">
                                    <span class="font-bold">C</span>
                                </div>

                                <div>
                                    <p class="font-semibold text-slate-800">
                                        Customer
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Melihat dashboard dan tracking shipment miliknya sendiri.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-green-50 to-sky-50 border border-green-100 rounded-2xl p-5">
                        <div class="text-2xl mb-3">🛡️</div>

                        <h3 class="font-bold text-slate-800">
                            Keamanan Akun
                        </h3>

                        <ul class="text-sm text-slate-600 mt-3 space-y-2">
                            <li>• Email harus unik.</li>
                            <li>• Password minimal 8 karakter.</li>
                            <li>• Password disimpan dalam bentuk hash.</li>
                            <li>• Role menentukan hak akses akun.</li>
                            <li>• Akun dapat dibuat aktif atau nonaktif.</li>
                        </ul>
                    </div>

                </div>

            </div>
        </div>
    </div>

</x-app-layout>
