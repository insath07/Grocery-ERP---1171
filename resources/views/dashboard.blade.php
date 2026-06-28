@extends('layouts.app')

@section('title', 'Dashboard | Enterprise Grocery ERP')
@section('page-title', 'Executive Dashboard')

@section('content')
@php($currency = \App\Models\Setting::current()->currency)

<div class="space-y-6">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([
            ['Today Sales', $currency.number_format($stats['today_sales'], 2), 'fa-sack-dollar', 'from-emerald-500 to-teal-500'],
            ['Monthly Sales', $currency.number_format($stats['monthly_sales'], 2), 'fa-calendar-days', 'from-blue-600 to-sky-500'],
            ['Total Revenue', $currency.number_format($stats['total_revenue'], 2), 'fa-chart-line', 'from-indigo-600 to-blue-500'],
            ['Profit Summary', $currency.number_format($stats['profit'], 2), 'fa-arrow-trend-up', 'from-violet-600 to-fuchsia-500'],
            ['Products', number_format($stats['total_products']), 'fa-box', 'from-slate-700 to-slate-500'],
            ['Categories', number_format($stats['total_categories']), 'fa-layer-group', 'from-cyan-600 to-blue-500'],
            ['Suppliers', number_format($stats['total_suppliers']), 'fa-truck', 'from-amber-500 to-orange-500'],
            ['Customers', number_format($stats['total_customers']), 'fa-users', 'from-rose-500 to-pink-500'],
        ] as $card)
            <div class="erp-card overflow-hidden p-0">
                <div class="relative p-5">
                    <div class="absolute right-0 top-0 h-24 w-24 rounded-bl-[3rem] bg-gradient-to-br {{ $card[3] }} opacity-15"></div>
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm font-bold text-slate-500 dark:text-slate-400">{{ $card[0] }}</div>
                            <div class="mt-2 text-2xl font-black text-slate-950 dark:text-white">{{ $card[1] }}</div>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br {{ $card[3] }} text-white shadow-lg">
                            <i class="fa-solid {{ $card[2] }}"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid gap-6 xl:grid-cols-[1.4fr_.8fr]">
        <div class="erp-card">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-xl font-black">Sales & Revenue Trend</h2>
                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-black text-blue-700 dark:bg-blue-950 dark:text-blue-200">Last 7 days</span>
            </div>
            <canvas id="salesChart" height="120"></canvas>
        </div>
        <div class="erp-card">
            <h2 class="mb-4 text-xl font-black">Inventory Health</h2>
            <canvas id="inventoryChart" height="190"></canvas>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="erp-card xl:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-xl font-black">Recent Sales</h2>
                <a href="{{ route('sales.index') }}" class="text-sm font-black text-blue-600">View all</a>
            </div>
            <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-800">
                <table class="erp-table">
                    <thead><tr><th>Invoice</th><th>Customer</th><th>Cashier</th><th>Total</th><th>Date</th></tr></thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($recentSales as $sale)
                            <tr>
                                <td><a class="font-black text-blue-600" href="{{ route('sales.invoice', $sale) }}">{{ $sale->invoice_number }}</a></td>
                                <td>{{ $sale->customer?->name ?? 'Walk-in' }}</td>
                                <td>{{ $sale->user?->name ?? 'System' }}</td>
                                <td class="font-black">{{ $currency }}{{ number_format($sale->grand_total, 2) }}</td>
                                <td>{{ $sale->sale_date->format('M d, h:i A') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">No sales yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="erp-card">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-xl font-black">Quick Actions</h2>
            </div>
            <div class="grid gap-3">
                <a href="{{ route('products.create') }}" class="erp-btn-secondary justify-start"><i class="fa-solid fa-plus text-blue-600"></i> Add Product</a>
                <a href="{{ route('purchases.create') }}" class="erp-btn-secondary justify-start"><i class="fa-solid fa-cart-plus text-blue-600"></i> Receive Purchase</a>
                <a href="{{ route('inventory.index') }}" class="erp-btn-secondary justify-start"><i class="fa-solid fa-warehouse text-blue-600"></i> Adjust Stock</a>
                <a href="{{ route('reports.index') }}" class="erp-btn-secondary justify-start"><i class="fa-solid fa-file-export text-blue-600"></i> Export Reports</a>
            </div>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="erp-card">
            <h2 class="mb-4 text-xl font-black">Low Stock Products</h2>
            <div class="space-y-3">
                @forelse($lowStockProducts as $product)
                    <a href="{{ route('products.show', $product) }}" class="flex items-center justify-between rounded-2xl border border-amber-200 bg-amber-50 p-3 dark:border-amber-900 dark:bg-amber-950/30">
                        <span class="font-bold">{{ $product->name }}</span>
                        <span class="rounded-full bg-amber-500 px-3 py-1 text-xs font-black text-white">{{ $product->quantity }}</span>
                    </a>
                @empty
                    <p class="text-sm text-slate-500">No low stock alerts.</p>
                @endforelse
            </div>
        </div>
        <div class="erp-card">
            <h2 class="mb-4 text-xl font-black">Recent Purchases</h2>
            <div class="space-y-3">
                @forelse($recentPurchases as $purchase)
                    <a href="{{ route('purchases.show', $purchase) }}" class="block rounded-2xl border border-slate-200 p-3 transition hover:border-blue-300 dark:border-slate-800">
                        <div class="font-black">{{ $purchase->purchase_number }}</div>
                        <div class="text-sm text-slate-500">{{ $purchase->supplier?->name }} • {{ $currency }}{{ number_format($purchase->total_cost, 2) }}</div>
                    </a>
                @empty
                    <p class="text-sm text-slate-500">No purchases yet.</p>
                @endforelse
            </div>
        </div>
        <div class="erp-card">
            <h2 class="mb-4 text-xl font-black">Recent Activity</h2>
            <div class="space-y-3">
                @forelse($recentLogs as $log)
                    <div class="rounded-2xl border border-slate-200 p-3 dark:border-slate-800">
                        <div class="text-xs font-black uppercase tracking-[0.16em] text-blue-600">{{ $log->module }} / {{ $log->action }}</div>
                        <div class="mt-1 text-sm">{{ $log->description }}</div>
                        <div class="mt-1 text-xs text-slate-500">{{ $log->created_at->diffForHumans() }}</div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No activity logs yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const salesLabels = @json($salesByDay->pluck('date'));
    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: salesLabels,
            datasets: [
                { label: 'Sales', data: @json($salesByDay->pluck('total')), borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,.12)', tension: .4, fill: true },
                { label: 'Purchases', data: @json($purchasesByDay->pluck('total')), borderColor: '#0ea5e9', backgroundColor: 'rgba(14,165,233,.10)', tension: .4, fill: true },
            ],
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    new Chart(document.getElementById('inventoryChart'), {
        type: 'doughnut',
        data: {
            labels: @json(array_keys($inventoryChart)),
            datasets: [{ data: @json(array_values($inventoryChart)), backgroundColor: ['#22c55e', '#f59e0b', '#ef4444'] }]
        },
        options: { plugins: { legend: { position: 'bottom' } } }
    });
</script>
@endpush
