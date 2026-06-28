@php
    try {
        $setting = \App\Models\Setting::current();
        $unreadNotifications = \App\Models\StockNotification::whereNull('read_at')->count();
    } catch (\Throwable) {
        $setting = (object) ['shop_name' => config('app.name'), 'shop_logo' => null, 'currency' => 'Rs.'];
        $unreadNotifications = 0;
    }

    $user = auth()->user();
    $canSee = fn (array $roles) => $user && ($user->isAdmin() || $user->hasRole($roles));
    $nav = [
        ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'fa-chart-line', 'roles' => ['manager']],
        ['label' => 'POS Billing', 'route' => 'pos.index', 'icon' => 'fa-cash-register', 'roles' => ['cashier']],
        ['label' => 'Sales', 'route' => 'sales.index', 'icon' => 'fa-receipt', 'roles' => ['manager', 'cashier']],
        ['label' => 'Categories', 'route' => 'categories.index', 'icon' => 'fa-layer-group', 'roles' => ['manager']],
        ['label' => 'Products', 'route' => 'products.index', 'icon' => 'fa-boxes-stacked', 'roles' => ['manager']],
        ['label' => 'Suppliers', 'route' => 'suppliers.index', 'icon' => 'fa-truck-field', 'roles' => ['manager']],
        ['label' => 'Purchases', 'route' => 'purchases.index', 'icon' => 'fa-cart-flatbed', 'roles' => ['manager']],
        ['label' => 'Customers', 'route' => 'customers.index', 'icon' => 'fa-users', 'roles' => ['manager', 'cashier']],
        ['label' => 'Inventory', 'route' => 'inventory.index', 'icon' => 'fa-warehouse', 'roles' => ['manager']],
        ['label' => 'Finance', 'route' => 'finance.index', 'icon' => 'fa-coins', 'roles' => ['manager']],
        ['label' => 'Reports', 'route' => 'reports.index', 'icon' => 'fa-file-waveform', 'roles' => ['manager']],
        ['label' => 'Notifications', 'route' => 'notifications.index', 'icon' => 'fa-bell', 'roles' => ['manager', 'cashier']],
        ['label' => 'Users', 'route' => 'users.index', 'icon' => 'fa-user-shield', 'roles' => ['admin']],
        ['label' => 'Settings', 'route' => 'settings.edit', 'icon' => 'fa-gear', 'roles' => ['admin']],
        ['label' => 'Activity Logs', 'route' => 'activity-logs.index', 'icon' => 'fa-clock-rotate-left', 'roles' => ['admin']],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $setting->shop_name)</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased">
    <div
        x-data="{ sidebarOpen: false, dark: localStorage.getItem('erp-theme') === 'dark' }"
        x-init="$watch('dark', value => localStorage.setItem('erp-theme', value ? 'dark' : 'light'))"
        :class="{ 'dark': dark }"
        class="min-h-screen bg-slate-100 text-slate-900 dark:bg-slate-950 dark:text-slate-100"
    >
        <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-30 bg-slate-950/60 lg:hidden" @click="sidebarOpen = false"></div>

        <aside
            class="fixed inset-y-0 left-0 z-40 w-72 transform border-r border-white/10 bg-slate-950 text-white shadow-2xl transition-transform duration-300 lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(59,130,246,0.35),_transparent_35%),linear-gradient(180deg,_#0f172a,_#020617)]"></div>
            <div class="relative flex h-full flex-col">
                <a href="{{ $user?->hasRole('cashier') ? route('pos.index') : route('dashboard') }}" class="flex items-center gap-3 px-6 py-6">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-400 to-blue-700 shadow-lg shadow-blue-900/50">
                        @if($setting->shop_logo)
                            <img src="{{ Storage::url($setting->shop_logo) }}" alt="Logo" class="h-10 w-10 rounded-xl object-cover">
                        @else
                            <i class="fa-solid fa-store text-xl"></i>
                        @endif
                    </div>
                    <div>
                        <div class="text-sm font-semibold uppercase tracking-[0.25em] text-sky-200">ERP</div>
                        <div class="text-lg font-black leading-tight">{{ $setting->shop_name }}</div>
                    </div>
                </a>

                <nav class="custom-scrollbar flex-1 space-y-1 overflow-y-auto px-4 pb-6">
                    @foreach($nav as $item)
                        @if($canSee($item['roles']) && Route::has($item['route']))
                            <a
                                href="{{ route($item['route']) }}"
                                class="group flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs(str($item['route'])->before('.').'.*') || request()->routeIs($item['route']) ? 'bg-white text-slate-950 shadow-lg shadow-sky-950/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}"
                            >
                                <i class="fa-solid {{ $item['icon'] }} w-5 text-center {{ request()->routeIs(str($item['route'])->before('.').'.*') || request()->routeIs($item['route']) ? 'text-blue-600' : 'text-sky-300 group-hover:text-sky-200' }}"></i>
                                <span>{{ $item['label'] }}</span>
                                @if($item['route'] === 'notifications.index' && $unreadNotifications > 0)
                                    <span class="ml-auto rounded-full bg-rose-500 px-2 py-0.5 text-xs text-white">{{ $unreadNotifications }}</span>
                                @endif
                            </a>
                        @endif
                    @endforeach
                </nav>

                <div class="relative border-t border-white/10 p-4">
                    <div class="rounded-3xl bg-white/10 p-4 backdrop-blur">
                        <div class="text-xs uppercase tracking-[0.2em] text-sky-200">Signed in as</div>
                        <div class="mt-1 font-bold">{{ $user?->name }}</div>
                        <div class="text-sm text-slate-300">{{ $user?->role?->name }}</div>
                    </div>
                </div>
            </div>
        </aside>

        <div class="lg:pl-72">
            <header class="sticky top-0 z-20 border-b border-slate-200/70 bg-white/80 backdrop-blur-xl dark:border-slate-800 dark:bg-slate-950/80">
                <div class="flex items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-4">
                        <button class="rounded-xl border border-slate-200 p-2 text-slate-700 lg:hidden dark:border-slate-700 dark:text-slate-200" @click="sidebarOpen = true">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.22em] text-blue-600">Enterprise Grocery ERP</p>
                            <h1 class="text-xl font-black text-slate-950 dark:text-white">@yield('page-title', 'Dashboard')</h1>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button @click="dark = !dark" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-100 dark:hover:bg-slate-900">
                            <i class="fa-solid" :class="dark ? 'fa-sun text-amber-300' : 'fa-moon text-blue-600'"></i>
                        </button>
                        <a href="{{ route('profile.edit') }}" class="hidden rounded-xl border border-slate-200 px-3 py-2 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50 sm:inline-flex dark:border-slate-700 dark:text-slate-100 dark:hover:bg-slate-900">
                            <i class="fa-solid fa-user mr-2 text-blue-600"></i> Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="rounded-xl bg-gradient-to-r from-blue-600 to-sky-500 px-4 py-2 text-sm font-bold text-white shadow-lg shadow-blue-500/20 transition hover:-translate-y-0.5">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="min-h-[calc(100vh-81px)] px-4 py-6 sm:px-6 lg:px-8">
                @if ($errors->any())
                    <div class="mb-6 rounded-3xl border border-rose-200 bg-rose-50 p-4 text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-200">
                        <div class="font-bold">Please fix the following:</div>
                        <ul class="mt-2 list-inside list-disc text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @isset($slot)
                    {{ $slot }}
                @endisset

                @yield('content')
            </main>
        </div>

        @if(session('success') || session('error') || session('status'))
            <script>
                window.addEventListener('DOMContentLoaded', () => {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        timer: 3200,
                        showConfirmButton: false,
                        icon: @json(session('error') ? 'error' : 'success'),
                        title: @json(session('error') ?? session('success') ?? session('status')),
                    });
                });
            </script>
        @endif
        @stack('scripts')
    </div>
</body>
</html>
