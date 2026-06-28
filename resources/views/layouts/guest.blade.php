<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Enterprise Grocery ERP') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-slate-900 antialiased">
    <div class="min-h-screen overflow-hidden bg-slate-950">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(14,165,233,.35),transparent_35%),radial-gradient(circle_at_80%_10%,rgba(37,99,235,.35),transparent_30%),linear-gradient(135deg,#020617,#0f172a)]"></div>
        <div class="relative grid min-h-screen lg:grid-cols-[1.1fr_.9fr]">
            <section class="hidden items-center px-12 lg:flex">
                <div class="max-w-2xl text-white">
                    <div class="mb-8 inline-flex items-center gap-3 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold backdrop-blur">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Premium grocery operations suite
                    </div>
                    <h1 class="text-6xl font-black leading-tight tracking-tight">Enterprise Grocery ERP</h1>
                    <p class="mt-6 text-xl leading-8 text-slate-300">
                        POS billing, inventory, purchases, suppliers, reports, finance, settings, and audit trails in one clean Laravel system.
                    </p>
                    <div class="mt-10 grid grid-cols-3 gap-4">
                        <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur">
                            <div class="text-3xl font-black">30+</div>
                            <div class="text-sm text-slate-300">Seed products</div>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur">
                            <div class="text-3xl font-black">3</div>
                            <div class="text-sm text-slate-300">ERP roles</div>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur">
                            <div class="text-3xl font-black">PDF</div>
                            <div class="text-sm text-slate-300">Invoices</div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="flex items-center justify-center p-6">
                <div class="w-full max-w-md rounded-[2rem] border border-white/15 bg-white/95 p-8 shadow-2xl shadow-blue-950/30 backdrop-blur-xl">
                    <a href="/" class="mb-8 flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-400 to-blue-700 text-xl font-black text-white shadow-lg">ERP</div>
                        <div>
                            <div class="text-xs font-bold uppercase tracking-[0.25em] text-blue-600">Laravel 12</div>
                            <div class="text-xl font-black text-slate-950">Enterprise Grocery ERP</div>
                        </div>
                    </a>
                    {{ $slot }}
                </div>
            </section>
        </div>
    </div>
</body>
</html>
