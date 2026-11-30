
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

    <main class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-br from-sky-50 via-white to-green-50 px-4 py-8 sm:px-6">

        <!-- Login Card -->
        <div class="w-full max-w-sm bg-white rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/60 px-6 py-8 sm:px-8 sm:py-9">

            {{ $slot }}

        </div>

        <!-- Footer -->
        <div class="mt-7 text-center text-xs text-slate-400">
            © {{ date('Y') }} RM Trace. All rights reserved.
        </div>

    </main>

</body>
</html>
