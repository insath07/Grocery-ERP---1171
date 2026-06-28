<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enterprise Grocery ERP</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 font-sans text-white">
    <main class="relative min-h-screen overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_15%,rgba(14,165,233,.35),transparent_35%),radial-gradient(circle_at_80%_0%,rgba(37,99,235,.35),transparent_30%),linear-gradient(135deg,#020617,#0f172a)]"></div>
        <div class="relative mx-auto flex min-h-screen max-w-7xl flex-col px-6 py-8">
            <nav class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-400 to-blue-700 text-lg font-black shadow-lg shadow-blue-900/40">ERP</div>
                    <div>
                        <div class="text-xs font-bold uppercase tracking-[0.25em] text-sky-200">Laravel 12</div>
                        <div class="text-xl font-black">Enterprise Grocery ERP</div>
                    </div>
                </div>
                <div class="flex gap-3">
                    @auth
                        <a href="{{ auth()->user()->hasRole('cashier') ? route('pos.index') : route('dashboard') }}" class="erp-btn">Open ERP</a>
                    @else
                        <a href="{{ route('login') }}" class="erp-btn">Login</a>
                    @endauth
                </div>
            </nav>

            <section class="grid flex-1 items-center gap-12 py-16 lg:grid-cols-[1.05fr_.95fr]">
                <div>
                    <div class="mb-6 inline-flex rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-bold text-sky-100 backdrop-blur">Small grocery shop, enterprise-grade workflow</div>
                    <h1 class="max-w-4xl text-5xl font-black leading-tight tracking-tight sm:text-7xl">
                        Premium grocery ERP for sales, stock, purchases, and reports.
                    </h1>
                    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">
                        A complete Laravel Blade system with role-based access, POS invoices, inventory auto updates, supplier purchasing, finance summaries, audit logs, and shop settings.
                    </p>
                    <div class="mt-10 flex flex-wrap gap-4">
                        <a href="{{ route('login') }}" class="erp-btn">Start billing</a>
                        <a href="#credentials" class="erp-btn-secondary border-white/20 bg-white/10 text-white hover:bg-white/20">View demo logins</a>
                    </div>
                </div>
                <div class="rounded-[2rem] border border-white/10 bg-white/10 p-6 shadow-2xl shadow-blue-950/40 backdrop-blur-xl">
                    <div class="rounded-[1.5rem] bg-white p-6 text-slate-950">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-sm font-black uppercase tracking-[0.2em] text-blue-600">Today</div>
                                <div class="text-3xl font-black">POS Command Center</div>
                            </div>
                            <div class="rounded-2xl bg-emerald-100 px-3 py-2 text-sm font-black text-emerald-700">Live stock</div>
                        </div>
                        <div class="mt-8 grid gap-4 sm:grid-cols-2">
                            @foreach(['Dashboard analytics', 'Barcode product search', 'PDF invoice print', 'Low stock alerts', 'Purchase receiving', 'Profit reporting'] as $feature)
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 font-bold">{{ $feature }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <section id="credentials" class="grid gap-4 pb-12 md:grid-cols-3">
                @foreach([
                    ['Admin', 'admin@grocery.com', 'Full system control'],
                    ['Manager', 'manager@grocery.com', 'Inventory, purchase, reports'],
                    ['Cashier', 'cashier@grocery.com', 'Fast POS billing'],
                ] as $login)
                    <div class="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur">
                        <div class="text-lg font-black">{{ $login[0] }}</div>
                        <div class="mt-2 text-sky-200">{{ $login[1] }}</div>
                        <div class="text-sm text-slate-300">Password: <span class="font-bold text-white">password</span></div>
                        <div class="mt-4 text-sm text-slate-300">{{ $login[2] }}</div>
                    </div>
                @endforeach
            </section>
        </div>
    </main>
</body>
</html>
