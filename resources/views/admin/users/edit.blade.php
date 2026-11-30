
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Edit Pengguna
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Perbarui informasi dan hak akses akun RM Trace.
                </p>
            </div>

            <a href="{{ route('admin.users.index') }}"
                class="px-5 py-3 rounded-xl bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200 transition">
                ← Kembali ke Daftar Pengguna
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="w-full mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                {{-- Form Edit --}}
                <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                    <div class="bg-gradient-to-r from-green-600 to-sky-500 px-6 py-5">
                        <h3 class="text-lg font-bold text-white">
                            Informasi Pengguna
                        </h3>
                        <p class="text-sm text-green-50 mt-1">
                            ID Pengguna: #{{ $user->id }}
                        </p>
                    </div>

                    <form action="{{ route('admin.users.update', $user) }}"
                        method="POST" class="p-6 space-y-6">

                        @csrf
                        @method('PUT')

                        {{-- Nama --}}
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>

                            <input type="text" id="name" name="name"
                                value="{{ old('name', $user->name) }}"
                                required maxlength="255"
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

                            <input type="email" id="email" name="email"
                                value="{{ old('email', $user->email) }}"
                                required maxlength="255" autocomplete="email"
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

                            <select id="role" name="role" required
                                class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                <option value="admin" @selected(old('role', $user->role) === 'admin')>
                                    Administrator
                                </option>

                                <option value="logistics_operator" @selected(old('role', $user->role) === 'logistics_operator')>
                                    Logistics Operator
                                </option>

                                <option value="customer" @selected(old('role', $user->role) === 'customer')>
                                    Customer
                                </option>
                            </select>

                            @error('role')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror

                            @if($user->id === auth()->id())
                                <p class="text-xs text-amber-600 mt-2">
                                    Akun yang sedang digunakan tidak dapat mengubah role sendiri.
                                </p>
                            @endif
                        </div>

                        {{-- Status --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-3">
                                Status Akun <span class="text-red-500">*</span>
                            </label>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                                <label class="flex items-center gap-3 p-4 rounded-xl border border-green-200 bg-green-50 cursor-pointer">
                                    <input type="radio" name="is_active" value="1"
                                        @checked((string) old('is_active', (int) $user->is_active) === '1')
                                        required
                                        @disabled($user->id === auth()->id())
                                        class="text-green-600 focus:ring-green-500">

                                    <div>
                                        <p class="font-semibold text-green-700">Aktif</p>
                                        <p class="text-xs text-green-600">Akun dapat digunakan.</p>
                                    </div>
                                </label>

                                <label class="flex items-center gap-3 p-4 rounded-xl border border-red-200 bg-red-50 cursor-pointer">
                                    <input type="radio" name="is_active" value="0"
                                        @checked((string) old('is_active', (int) $user->is_active) === '0')
                                        required
                                        @disabled($user->id === auth()->id())
                                        class="text-red-600 focus:ring-red-500">

                                    <div>
                                        <p class="font-semibold text-red-700">Nonaktif</p>
                                        <p class="text-xs text-red-600">Akun tidak dapat digunakan.</p>
                                    </div>
                                </label>

                            </div>

                            @if($user->id === auth()->id())
                                <input type="hidden" name="is_active" value="1">
                                <p class="text-xs text-amber-600 mt-2">
                                    Status akun sendiri tidak dapat dinonaktifkan.
                                </p>
                            @endif

                            @error('is_active')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="border-t border-slate-100 pt-6">
                            <h4 class="font-bold text-slate-800">
                                Atur Ulang Password
                            </h4>

                            <p class="text-sm text-slate-500 mt-1 mb-4">
                                Kosongkan kedua kolom jika tidak ingin mengubah password.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                <div>
                                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                                        Password Baru
                                    </label>

                                    <input type="password" id="password" name="password"
                                        minlength="8" autocomplete="new-password"
                                        placeholder="Minimal 8 karakter"
                                        class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">

                                    @error('password')
                                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-2">
                                        Konfirmasi Password Baru
                                    </label>

                                    <input type="password" id="password_confirmation"
                                        name="password_confirmation" minlength="8"
                                        autocomplete="new-password"
                                        placeholder="Ulangi password baru"
                                        class="w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500">
                                </div>

                            </div>
                        </div>

                        {{-- Tombol --}}
                        <div class="flex flex-col sm:flex-row justify-end gap-3 pt-5 border-t border-slate-100">

                            <a href="{{ route('admin.users.index') }}"
                                class="px-6 py-3 rounded-xl bg-slate-100 text-slate-700 text-center font-semibold hover:bg-slate-200 transition">
                                Batal
                            </a>

                            <button type="submit"
                                class="px-6 py-3 rounded-xl bg-gradient-to-r from-green-600 to-sky-500 text-white font-semibold shadow-md hover:shadow-lg transition">
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>
                </div>

                {{-- Ringkasan Akun --}}
                <div class="space-y-5">

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">

                        <h3 class="font-bold text-slate-800 mb-4">
                            Ringkasan Akun
                        </h3>

                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-14 h-14 rounded-full bg-gradient-to-br from-green-500 to-sky-500 flex items-center justify-center text-white text-xl font-bold">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>

                            <div class="min-w-0">
                                <p class="font-bold text-slate-800">
                                    {{ $user->name }}
                                </p>
                                <p class="text-sm text-slate-500 break-all">
                                    {{ $user->email }}
                                </p>
                            </div>
                        </div>

                        <div class="space-y-3 text-sm border-t border-slate-100 pt-4">

                            <div class="flex justify-between gap-3">
                                <span class="text-slate-500">ID Pengguna</span>
                                <span class="font-semibold text-slate-700">#{{ $user->id }}</span>
                            </div>

                            <div class="flex justify-between gap-3">
                                <span class="text-slate-500">Dibuat</span>
                                <span class="font-semibold text-slate-700">
                                    {{ $user->created_at?->format('d M Y') ?? '-' }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-3">
                                <span class="text-slate-500">Terakhir diperbarui</span>
                                <span class="font-semibold text-slate-700">
                                    {{ $user->updated_at?->format('d M Y') ?? '-' }}
                                </span>
                            </div>

                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-green-50 to-sky-50 border border-green-100 rounded-2xl p-5">
                        <div class="text-2xl mb-3">🛡️</div>

                        <h3 class="font-bold text-slate-800">
                            Keamanan Akun
                        </h3>

                        <p class="text-sm text-slate-600 mt-2">
                            Perubahan role dan status akun akan memengaruhi hak akses pengguna.
                            Pastikan perubahan dilakukan dengan benar.
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </div>

</x-app-layout>
