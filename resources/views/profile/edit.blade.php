
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                My Profile
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Kelola informasi akun dan keamanan akun RM Trace.
            </p>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="w-full px-4 sm:px-6 lg:px-8">

            {{-- Informasi Profil dan Password --}}
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

                {{-- Informasi Profil --}}
                <div class="p-6 sm:p-8 bg-white shadow-sm rounded-xl border border-slate-100">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-11 h-11 rounded-xl bg-green-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-700" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800">
                                Informasi Profil
                            </h3>
                            <p class="text-xs text-slate-500">
                                Kelola nama dan alamat email akun.
                            </p>
                        </div>
                    </div>

                    @include('profile.partials.update-profile-information-form')
                </div>

                {{-- Ubah Password --}}
                <div class="p-6 sm:p-8 bg-white shadow-sm rounded-xl border border-slate-100">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-11 h-11 rounded-xl bg-sky-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-sky-700" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm10-11V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800">
                                Keamanan Akun
                            </h3>
                            <p class="text-xs text-slate-500">
                                Perbarui password untuk keamanan akun.
                            </p>
                        </div>
                    </div>

                    @include('profile.partials.update-password-form')
                </div>

            </div>

            {{-- Hapus Akun --}}
            <div class="mt-6 p-6 sm:p-8 bg-white shadow-sm rounded-xl border border-red-100">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-11 h-11 rounded-xl bg-red-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-9 0h12"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800">
                            Hapus Akun
                        </h3>
                        <p class="text-xs text-slate-500">
                            Pengaturan penghapusan akun RM Trace.
                        </p>
                    </div>
                </div>

                @include('profile.partials.delete-user-form')
            </div>

        </div>
    </div>
</x-app-layout>
