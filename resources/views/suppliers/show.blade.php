@extends('layouts.app')

@section('title', $supplier->name.' | Supplier')
@section('page-title', 'Supplier Details')

@section('content')
<div class="grid gap-6 xl:grid-cols-[.8fr_1.2fr]">
    <div class="erp-card">
        <h2 class="text-3xl font-black">{{ $supplier->name }}</h2>
        <p class="mt-1 text-slate-500">{{ $supplier->company_name }}</p>
        <div class="mt-5 flex gap-2">
            <a href="{{ route('suppliers.edit', $supplier) }}" class="erp-btn-secondary">Edit</a>
            <a href="{{ route('purchases.create', ['supplier_id' => $supplier->id]) }}" class="erp-btn">New Purchase</a>
        </div>
        <div class="mt-6 grid gap-3">
            @foreach([
                ['Phone', $supplier->phone],
                ['Email', $supplier->email],
                ['Payment Terms', $supplier->payment_terms],
                ['Outstanding Balance', 'Rs.'.number_format($supplier->outstanding_balance, 2)],
                ['Status', ucfirst($supplier->status)],
                ['Address', $supplier->address],
            ] as $row)
                <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-950">
                    <div class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">{{ $row[0] }}</div>
                    <div class="mt-1 font-semibold">{{ $row[1] ?: '-' }}</div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="space-y-6">
        <div class="erp-card">
            <h2 class="mb-4 text-xl font-black">Purchase History</h2>
            <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-800">
                <table class="erp-table">
                    <thead><tr><th>Purchase</th><th>Date</th><th>Status</th><th>Total</th></tr></thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($supplier->purchases->sortByDesc('purchase_date') as $purchase)
                            <tr>
                                <td><a class="font-black text-blue-600" href="{{ route('purchases.show', $purchase) }}">{{ $purchase->purchase_number }}</a></td>
                                <td>{{ $purchase->purchase_date->format('Y-m-d') }}</td>
                                <td>{{ ucfirst($purchase->payment_status) }}</td>
                                <td>Rs.{{ number_format($purchase->total_cost, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center">No purchase history yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="erp-card">
            <h2 class="mb-4 text-xl font-black">Supplied Products</h2>
            <div class="grid gap-3 md:grid-cols-2">
                @forelse($supplier->products as $product)
                    <a href="{{ route('products.show', $product) }}" class="rounded-2xl border border-slate-200 p-4 font-bold hover:border-blue-300 dark:border-slate-800">{{ $product->name }}</a>
                @empty
                    <p class="text-sm text-slate-500">No products linked to this supplier.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
