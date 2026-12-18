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
    <body class="font-sans text-slate-800 antialiased">
        <div class="min-h-screen grid lg:grid-cols-2 bg-slate-100">
            <div class="hidden lg:flex items-center justify-center bg-slate-900 px-12">
                <div class="max-w-md">
                    <div class="flex items-center gap-3 text-white">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-400 text-slate-950 text-xl font-bold shadow-lg shadow-amber-950/20">PE</div>
                        <div>
                            <p class="text-xl font-semibold">Pastas Elena</p>
                            <p class="text-sm text-slate-400">Gestión comercial</p>
                        </div>
                    </div>
                    <p class="mt-10 text-3xl font-semibold leading-tight text-white">Pedidos, productos y ventas, en un solo lugar.</p>
                </div>
            </div>

            <div class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-10">
                <div class="w-full max-w-md">
                    <div class="mb-8 flex items-center gap-3 lg:hidden">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-400 text-sm font-bold text-slate-950">PE</div>
                        <span class="text-lg font-semibold text-slate-900">Pastas Elena</span>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
