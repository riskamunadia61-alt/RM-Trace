
<x-guest-layout>

    <div class="w-full max-w-md mx-auto">

        <!-- Login Header -->
        <div class="text-center mb-7">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-green-600 to-sky-500 text-white shadow-lg shadow-green-200 mb-5">
                <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 3v18M3 12h18"></path>
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="M12 3a14 14 0 0 1 0 18"/>
                </svg>
            </div>

            <p class="text-sm font-semibold text-green-600 tracking-wider uppercase">
                Welcome Back
            </p>

            <h2 class="text-2xl font-extrabold text-slate-800 mt-2">
                Sign In to RM Trace
            </h2>

            <p class="text-sm text-slate-500 mt-3 leading-relaxed">
                Masuk ke akun Anda untuk mengakses sistem manajemen dan pelacakan pengiriman.
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-5" :status="session('status')" />

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div>
                <x-input-label
                    for="email"
                    :value="__('Email Address')"
                    class="font-semibold text-slate-700"
                />

                <div class="relative mt-2">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                d="M3 7l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>

                    <x-text-input
                        id="email"
                        class="block w-full pl-12 pr-4 py-3 rounded-xl border-slate-200 bg-white focus:border-green-500 focus:ring-green-500"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Enter your email address"
                    />
                </div>

                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-5">
                <x-input-label
                    for="password"
                    :value="__('Password')"
                    class="font-semibold text-slate-700"
                />

                <div class="relative mt-2">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                d="M7 10V7a5 5 0 0110 0v3m-12 0h14v11H5V10z"/>
                        </svg>
                    </div>

                    <x-text-input
                        id="password"
                        class="block w-full pl-12 pr-12 py-3 rounded-xl border-slate-200 bg-white focus:border-green-500 focus:ring-green-500"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Enter your password"
                    />

                    <button
                        type="button"
                        onclick="togglePassword()"
                        class="absolute inset-y-0 right-0 px-4 flex items-center text-slate-400 hover:text-green-600"
                        aria-label="Show or hide password"
                    >
                        <svg id="eye-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex flex-wrap items-center justify-between gap-3 mt-5">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="rounded border-slate-300 text-green-600 shadow-sm focus:ring-green-500"
                    >

                    <span class="ms-2 text-sm text-slate-600">
                        Remember me
                    </span>
                </label>

                @if (Route::has('password.request'))
                    <a
                        href="{{ route('password.request') }}"
                        class="text-sm font-semibold text-green-600 hover:text-sky-600 transition"
                    >
                        Forgot password?
                    </a>
                @endif
            </div>

            <!-- Login Button -->
            <div class="mt-7">
                <button
                    type="submit"
                    class="w-full flex justify-center items-center gap-2 px-6 py-3.5 rounded-xl bg-gradient-to-r from-green-600 to-sky-500 text-white font-bold shadow-lg shadow-green-200 hover:from-green-700 hover:to-sky-600 hover:shadow-xl transition duration-200"
                >
                    Sign In

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 12h14m-6-6l6 6-6 6"/>
                    </svg>
                </button>
            </div>

        </form>

        <!-- Footer -->
        <div class="mt-7 pt-5 border-t border-slate-100 text-center">
            <p class="text-xs text-slate-400">
                Secure access to RM Trace Logistics Management System
            </p>
        </div>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('eye-icon');

            if (password.type === 'password') {
                password.type = 'text';
                icon.style.opacity = '0.5';
            } else {
                password.type = 'password';
                icon.style.opacity = '1';
            }
        }
    </script>

</x-guest-layout>
