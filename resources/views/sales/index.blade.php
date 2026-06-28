@extends('layouts.app')

@section('title', 'Sales | Enterprise Grocery ERP')
@section('page-title', 'Sales History')

@section('content')
<div class="space-y-6">
    <div class="erp-card">
        <form class="grid gap-3 lg:grid-cols-6" method="GET">
            <input class="erp-input lg:col-span-2" name="search" value="{{ request('search') }}" placeholder="Search invoice...">
            <select class="erp-input" name="customer_id">
                <option value="">Customer</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" @selected(request('customer_id') == $customer->id)>{{ $customer->name }}</option>
                @endforeach
            </select>
            <input class="erp-input" type="date" name="date_from" value="{{ request('date_from') }}">
            <input class="erp-input" type="date" name="date_to" value="{{ request('date_to') }}">
            <button class="erp-btn-secondary">Filter</button>
        </form>
    </div>
    <div class="erp-card overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="erp-table">
                <thead><tr><th>Invoice</th><th>Customer</th><th>Cashier</th><th>Payment</th><th>Total</th><th>Date</th><th></th></tr></thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($sales as $sale)
                        <tr>
                            <td><a class="font-black text-blue-600" href="{{ route('sales.invoice', $sale) }}">{{ $sale->invoice_number }}</a></td>
                            <td>{{ $sale->customer?->name ?? 'Walk-in' }}</td>
                            <td>{{ $sale->user?->name }}</td>
                            <td>{{ ucfirst($sale->payment_method) }} / {{ ucfirst($sale->payment_status) }}</td>
                            <td class="font-black">Rs.{{ number_format($sale->grand_total, 2) }}</td>
                            <td>{{ $sale->sale_date->format('Y-m-d H:i') }}</td>
                            <td class="text-right"><a class="erp-btn-secondary px-3 py-2" href="{{ route('sales.show', $sale) }}">Details</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">No sales found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 p-4 dark:border-slate-800">{{ $sales->links() }}</div>
    </div>
</div>
@endsection
