<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIMLAB PKS') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#f5f7f5] font-sans text-slate-800 antialiased">
        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-emerald-200/35 blur-3xl"></div>
            <div class="absolute -bottom-40 -right-24 h-[30rem] w-[30rem] rounded-full bg-green-200/30 blur-3xl"></div>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-white via-[#f5f7f5] to-[#f5f7f5]"></div>
        </div>

        <main class="relative flex min-h-screen items-center justify-center px-4 py-10 sm:px-6">
            <section class="w-full max-w-md overflow-hidden rounded-3xl border border-[#e7ece8] bg-white p-6 shadow-2xl shadow-[#183b2b]/10 sm:p-9">
                {{ $slot }}
                <p class="mt-8 border-t border-[#e7ece8] pt-5 text-center text-[10px] font-medium uppercase tracking-[0.18em] text-slate-400">
                    Prime Agri Resources <span class="mx-1.5 text-forest-600">·</span> PKS Laboratory
                </p>
            </section>
        </main>
    </body>
</html>
