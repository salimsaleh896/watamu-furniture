<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Watamu Rattan Furniture') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Fallback CSS in case Vite / public/build is not active -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .wrf-guest-logo {
            height: 64px;
            width: auto;
            max-width: 180px;
            object-fit: contain;
        }
    </style>
</head>

<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
        <div>
            <a href="{{ route('welcome') }}" class="inline-flex items-center justify-center rounded-xl bg-[#f8f3e8] px-4 py-2 border border-stone-200 shadow-sm">
                <img src="{{ asset('logob/logo2.png') }}"
                    alt="Watamu Rattan Furniture Logo"
                    class="wrf-guest-logo h-16 w-auto object-contain">
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
            {{ $slot }}
        </div>
    </div>
</body>

</html>