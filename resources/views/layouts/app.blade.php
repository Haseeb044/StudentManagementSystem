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
    <body class="font-sans antialiased bg-slate-950 text-slate-100">
        <div class="relative min-h-screen bg-[radial-gradient(circle_at_top,_rgba(56,189,248,0.18),_transparent_30%),linear-gradient(180deg,_#020617_0%,_#0f172a_40%,_#f8fafc_40%,_#f8fafc_100%)]">
            <div class="pointer-events-none absolute inset-x-0 top-0 h-80 z-0 bg-[linear-gradient(180deg,rgba(15,23,42,0.95),rgba(15,23,42,0.65),transparent)]"></div>

            <div class="relative z-10">
                @include('layouts.navigation')
            </div>

            @isset($header)
                <header class="relative z-10 border-b border-white/10 bg-slate-950/70 backdrop-blur-xl">
                    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="relative z-10">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
