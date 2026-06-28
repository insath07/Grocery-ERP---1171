@extends('layouts.app')

@section('title', 'Purchases | Enterprise Grocery ERP')
@section('page-title', 'Purchase Management')

@section('content')
<div class="space-y-6">
    <div class="erp-card">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-2xl font-black">Purchases</h2>
                <p class="text-sm text-slate-500">Receive supplier purchases and automatically increase product stock.</p>
            </div>
            <a href="{{ route('purchases.create') }}" class="erp-btn"><i class="fa-solid fa-plus"></i> New Purchase</a>
        </div>
        <form method="GET" class="mt-6 grid gap-3 lg:grid-cols-6">
            <input class="erp-input lg:col-span-2" name="search" value="{{ request('search') }}" placeholder="PO number or supplier invoice...">
            <select class="erp-input" name="supplier_id">
                <option value="">Supplier</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected(request('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                @endforeach
            </select>
            <select class="erp-input" name="payment_status">
                <option value="">Payment</option>
                @foreach(['paid','partial','unpaid'] as $status)
                    <option value="{{ $status }}" @selected(request('payment_status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <input class="erp-input" type="date" name="date_from" value="{{ request('date_from') }}">
            <button class="erp-btn-secondary">Filter</button>
        </form>
    </div>

    <div class="erp-card overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="erp-table">
                <thead><tr><th>Purchase</th><th>Supplier</th><th>Date</th><th>Stock</th><th>Payment</th><th>Total</th><th></th></tr></thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($purchases as $purchase)
                        <tr>
                            <td><a href="{{ route('purchases.show', $purchase) }}" class="font-black text-blue-600">{{ $purchase->purchase_number }}</a><div class="text-xs text-slate-500">{{ $purchase->supplier_invoice_number }}</div></td>
                            <td>{{ $purchase->supplier?->name }}</td>
                            <td>{{ $purchase->purchase_date->format('Y-m-d') }}</td>
                            <td>{{ ucfirst($purchase->status) }}</td>
                            <td><span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-black text-slate-700">{{ ucfirst($purchase->payment_status) }}</span></td>
                            <td class="font-black">Rs.{{ number_format($purchase->total_cost, 2) }}</td>
                            <td class="text-right"><a class="erp-btn-secondary px-3 py-2" href="{{ route('purchases.show', $purchase) }}">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">No purchases found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 p-4 dark:border-slate-800">{{ $purchases->links() }}</div>
    </div>
</div>
@endsection
