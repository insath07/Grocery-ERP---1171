@extends('layouts.app')

@section('title', 'Today Sales | Enterprise Grocery ERP')
@section('page-title', 'Today Sales')

@section('content')
<div class="erp-card overflow-hidden p-0">
    <div class="flex items-center justify-between p-5">
        <h2 class="text-xl font-black">Today Sales</h2>
        <a href="{{ route('pos.index') }}" class="erp-btn-secondary">Back to POS</a>
    </div>
    <div class="overflow-x-auto">
        <table class="erp-table">
            <thead><tr><th>Invoice</th><th>Customer</th><th>Cashier</th><th>Method</th><th>Total</th><th>Time</th></tr></thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($sales as $sale)
                    <tr>
                        <td><a class="font-black text-blue-600" href="{{ route('sales.invoice', $sale) }}">{{ $sale->invoice_number }}</a></td>
                        <td>{{ $sale->customer?->name ?? 'Walk-in' }}</td>
                        <td>{{ $sale->user?->name }}</td>
                        <td>{{ ucfirst($sale->payment_method) }}</td>
                        <td class="font-black">Rs.{{ number_format($sale->grand_total, 2) }}</td>
                        <td>{{ $sale->sale_date->format('h:i A') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">No sales today.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-200 p-4 dark:border-slate-800">{{ $sales->links() }}</div>
</div>
@endsection
