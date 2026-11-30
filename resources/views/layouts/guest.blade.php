
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login | RM Trace</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-slate-800">

    <div class="min-h-screen grid lg:grid-cols-2">

        <!-- PANEL KIRI: IDENTITAS RM TRACE -->
        <section class="hidden lg:flex relative overflow-hidden flex-col justify-between bg-gradient-to-br from-green-700 via-teal-600 to-sky-600 p-12 xl:p-16 text-white">

            <!-- Dekorasi -->
            <div class="absolute -top-32 -right-24 w-96 h-96 rounded-full border border-white/10"></div>
            <div class="absolute top-20 -right-10 w-72 h-72 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-40 -left-20 w-96 h-96 rounded-full bg-white/5"></div>

            <!-- Logo -->
            <div class="relative z-10 flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center">
                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"></path>
                    </svg>
                </div>

                <div>
                    <h1 class="text-2xl font-extrabold tracking-wide">RM TRACE</h1>
                    <p class="text-xs text-white/75 tracking-widest">GLOBAL LOGISTICS</p>
                </div>
            </div>

            <!-- Konten Utama -->
            <div class="relative z-10 max-w-xl">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 text-sm mb-8">
                    <span class="w-2 h-2 rounded-full bg-green-300"></span>
                    Smart Logistics Tracking System
                </span>

                <h2 class="text-4xl xl:text-5xl font-extrabold leading-tight mb-6">
                    Connecting the World,
                    <span class="text-sky-200">Tracking Every Journey.</span>
                </h2>

                <p class="text-lg leading-relaxed text-white/80 max-w-lg">
                    Pantau perjalanan pengiriman, kelola informasi logistik,
                    dan dapatkan pembaruan status pengiriman dalam satu platform.
                </p>

                <div class="grid grid-cols-2 gap-4 mt-12">
                    <div class="rounded-2xl bg-white/10 border border-white/15 p-5">
                        <div class="text-2xl font-bold">Real-Time</div>
                        <p class="text-sm text-white/70 mt-1">Shipment Monitoring</p>
                    </div>

                    <div class="rounded-2xl bg-white/10 border border-white/15 p-5">
                        <div class="text-2xl font-bold">Global</div>
                        <p class="text-sm text-white/70 mt-1">Logistics Network</p>
                    </div>
                </div>
            </div>

            <!-- Footer Panel -->
            <div class="relative z-10 text-sm text-white/60">
                © {{ date('Y') }} RM Trace. Global Logistics Tracking System.
            </div>
        </section>

        <!-- PANEL KANAN: FORM LOGIN -->
        <main class="flex flex-col justify-center items-center bg-gradient-to-br from-sky-50 via-white to-green-50 px-6 py-10 sm:px-10">

            <!-- Logo untuk layar mobile -->
            <div class="lg:hidden mb-10 text-center">
                <a href="/" class="inline-flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-green-600 to-sky-500 text-white flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"></path>
                        </svg>
                    </div>

                    <div class="text-left">
                        <div class="text-xl font-extrabold tracking-wide text-slate-800">RM TRACE</div>
                        <div class="text-xs tracking-widest text-slate-500">GLOBAL LOGISTICS</div>
                    </div>
                </a>
            </div>

            <div class="w-full max-w-md">
                {{ $slot }}
            </div>

            <div class="mt-10 text-center text-xs text-slate-400">
                © {{ date('Y') }} RM Trace. All rights reserved.
            </div>
        </main>

    </div>

</body>
</html>
