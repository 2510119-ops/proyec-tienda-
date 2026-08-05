<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center bg-gradient-to-br from-cielo-50 via-crema to-lila-50 px-4 pt-6 sm:pt-0">
            <div>
                <a href="/" class="inline-flex items-center gap-2">
                    <x-application-logo class="h-16 w-16 fill-current text-cielo-600" />
                </a>
            </div>

            <div class="mt-6 w-full overflow-hidden rounded-[24px] border border-white/60 bg-white/90 px-6 py-8 shadow-elevada backdrop-blur sm:max-w-md sm:px-8">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
