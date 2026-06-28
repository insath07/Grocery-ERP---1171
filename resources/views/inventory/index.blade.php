@extends('layouts.app')

@section('title', 'Inventory | Enterprise Grocery ERP')
@section('page-title', 'Inventory Management')

@section('content')
<div class="grid gap-6 xl:grid-cols-[1.1fr_.9fr]">
    <div class="space-y-6">
        <div class="erp-card">
            <h2 class="text-2xl font-black">Current Stock</h2>
            <form method="GET" class="mt-5 grid gap-3 md:grid-cols-[1fr_180px_auto]">
                <input class="erp-input" name="search" value="{{ request('search') }}" placeholder="Search products...">
                <select class="erp-input" name="stock_status">
                    <option value="">All stock</option>
                    <option value="low" @selected(request('stock_status') === 'low')>Low stock</option>
                    <option value="out" @selected(request('stock_status') === 'out')>Out of stock</option>
                    <option value="expiring" @selected(request('stock_status') === 'expiring')>Expiring soon</option>
                </select>
                <button class="erp-btn-secondary">Filter</button>
            </form>
        </div>
        <div class="erp-card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table class="erp-table">
                    <thead><tr><th>Product</th><th>Category</th><th>Stock</th><th>Minimum</th><th>Expiry</th><th>Status</th></tr></thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($products as $product)
                            <tr>
                                <td><a href="{{ route('products.show', $product) }}" class="font-black text-blue-600">{{ $product->name }}</a><div class="text-xs text-slate-500">{{ $product->sku }}</div></td>
                                <td>{{ $product->category?->name ?? '-' }}</td>
                                <td class="font-black">{{ $product->quantity }}</td>
                                <td>{{ $product->minimum_stock_level }}</td>
                                <td>{{ $product->expiry_date?->format('Y-m-d') ?? '-' }}</td>
                                <td>
                                    @if($product->quantity === 0)
                                        <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-black text-rose-700">Out</span>
                                    @elseif($product->quantity <= $product->minimum_stock_level)
                                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-black text-amber-700">Low</span>
                                    @elseif($product->expiry_date && $product->expiry_date->lte(now()->addDays(30)))
                                        <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-black text-orange-700">Expiry Alert</span>
                                    @else
                                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-black text-emerald-700">Healthy</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center">No inventory records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-200 p-4 dark:border-slate-800">{{ $products->links() }}</div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="erp-card">
            <h2 class="text-xl font-black">Stock Adjustment</h2>
            <form method="POST" action="{{ route('inventory.adjust') }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="erp-label">Product</label>
                    <select class="erp-input" name="product_id" required>
                        <option value="">Select product</option>
                        @foreach($adjustProducts as $product)
                            <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->quantity }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid gap-3 md:grid-cols-2">
                    <div>
                        <label class="erp-label">Type</label>
                        <select class="erp-input" name="adjustment_type">
                            <option value="increase">Increase</option>
                            <option value="decrease">Decrease</option>
                            <option value="set">Set exact stock</option>
                        </select>
                    </div>
                    <div>
                        <label class="erp-label">Quantity</label>
                        <input class="erp-input" type="number" min="0" name="quantity" required>
                    </div>
                </div>
                <div>
                    <label class="erp-label">Note</label>
                    <textarea class="erp-input min-h-20" name="note"></textarea>
                </div>
                <button class="erp-btn w-full">Apply Adjustment</button>
            </form>
        </div>

        <div class="erp-card">
            <h2 class="mb-4 text-xl font-black">Inventory Movement History</h2>
            <div class="space-y-3">
                @forelse($logs as $log)
                    <div class="rounded-2xl border border-slate-200 p-3 dark:border-slate-800">
                        <div class="flex items-center justify-between gap-3">
                            <div class="font-black">{{ $log->product?->name }}</div>
                            <div class="{{ $log->quantity_change < 0 ? 'text-rose-600' : 'text-emerald-600' }} font-black">{{ $log->quantity_change }}</div>
                        </div>
                        <div class="text-xs text-slate-500">{{ Str::headline($log->type) }} • {{ $log->created_at->format('Y-m-d H:i') }} • {{ $log->user?->name ?? 'System' }}</div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No movement logs yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
