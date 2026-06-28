@extends('layouts.app')

@section('title', $product->name.' | Product')
@section('page-title', 'Product Details')

@section('content')
<div class="grid gap-6 xl:grid-cols-[.8fr_1.2fr]">
    <div class="erp-card">
        <div class="flex items-start gap-4">
            <div class="flex h-24 w-24 items-center justify-center rounded-3xl bg-blue-50 text-blue-600 dark:bg-blue-950">
                @if($product->image)
                    <img src="{{ Storage::url($product->image) }}" class="h-24 w-24 rounded-3xl object-cover" alt="">
                @else
                    <i class="fa-solid fa-box-open text-3xl"></i>
                @endif
            </div>
            <div>
                <h2 class="text-3xl font-black">{{ $product->name }}</h2>
                <p class="mt-1 text-slate-500">{{ $product->sku }} • {{ $product->barcode ?? 'No barcode' }}</p>
                <div class="mt-3 flex gap-2">
                    <a href="{{ route('products.edit', $product) }}" class="erp-btn-secondary px-4 py-2">Edit</a>
                    <a href="{{ route('products.index') }}" class="erp-btn-secondary px-4 py-2">Back</a>
                </div>
            </div>
        </div>
        <div class="mt-6 grid grid-cols-2 gap-3">
            @foreach([
                ['Category', $product->category?->name ?? '-'],
                ['Supplier', $product->supplier?->name ?? '-'],
                ['Purchase Price', 'Rs.'.number_format($product->purchase_price, 2)],
                ['Selling Price', 'Rs.'.number_format($product->selling_price, 2)],
                ['Quantity', $product->quantity],
                ['Minimum Level', $product->minimum_stock_level],
                ['Discount', $product->discount.'%'],
                ['Tax', $product->tax.'%'],
                ['Expiry', $product->expiry_date?->format('Y-m-d') ?? '-'],
                ['Status', ucfirst($product->status)],
            ] as $row)
                <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-950">
                    <div class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">{{ $row[0] }}</div>
                    <div class="mt-1 font-black">{{ $row[1] }}</div>
                </div>
            @endforeach
        </div>
        <div class="mt-6 rounded-2xl bg-slate-50 p-4 dark:bg-slate-950">
            <div class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">Description</div>
            <p class="mt-2 text-sm leading-6">{{ $product->description ?: 'No product description added.' }}</p>
        </div>
    </div>

    <div class="erp-card">
        <h2 class="mb-4 text-xl font-black">Stock Movement History</h2>
        <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-800">
            <table class="erp-table">
                <thead><tr><th>Date</th><th>Type</th><th>Before</th><th>Change</th><th>After</th><th>User</th></tr></thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($product->inventoryLogs->sortByDesc('created_at') as $log)
                        <tr>
                            <td>{{ $log->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ Str::headline($log->type) }}</td>
                            <td>{{ $log->quantity_before }}</td>
                            <td class="{{ $log->quantity_change < 0 ? 'text-rose-600' : 'text-emerald-600' }} font-black">{{ $log->quantity_change }}</td>
                            <td>{{ $log->quantity_after }}</td>
                            <td>{{ $log->user?->name ?? 'System' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">No stock movements yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
