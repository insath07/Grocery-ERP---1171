@extends('layouts.app')

@section('title', $purchase->purchase_number.' | Purchase')
@section('page-title', 'Purchase Details')

@section('content')
<div class="space-y-6">
    <div class="erp-card">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h2 class="text-3xl font-black">{{ $purchase->purchase_number }}</h2>
                <p class="text-slate-500">{{ $purchase->supplier?->name }} • {{ $purchase->purchase_date->format('Y-m-d') }}</p>
            </div>
            <a href="{{ route('purchases.index') }}" class="erp-btn-secondary">Back to Purchases</a>
        </div>
        <div class="mt-6 grid gap-3 md:grid-cols-4">
            @foreach([
                ['Supplier Invoice', $purchase->supplier_invoice_number ?: '-'],
                ['Stock Status', ucfirst($purchase->status)],
                ['Payment', ucfirst($purchase->payment_status)],
                ['Total Cost', 'Rs.'.number_format($purchase->total_cost, 2)],
            ] as $row)
                <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-950">
                    <div class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">{{ $row[0] }}</div>
                    <div class="mt-1 font-black">{{ $row[1] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="erp-card overflow-hidden p-0">
        <div class="p-5 text-xl font-black">Items</div>
        <div class="overflow-x-auto">
            <table class="erp-table">
                <thead><tr><th>Product</th><th>Quantity</th><th>Purchase Price</th><th>Line Total</th></tr></thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($purchase->items as $item)
                        <tr>
                            <td><a class="font-black text-blue-600" href="{{ route('products.show', $item->product) }}">{{ $item->product?->name }}</a></td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rs.{{ number_format($item->purchase_price, 2) }}</td>
                            <td class="font-black">Rs.{{ number_format($item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
