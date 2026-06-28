@extends('layouts.app')

@section('title', $customer->name.' | Customer')
@section('page-title', 'Customer Details')

@section('content')
<div class="grid gap-6 xl:grid-cols-[.8fr_1.2fr]">
    <div class="erp-card">
        <h2 class="text-3xl font-black">{{ $customer->name }}</h2>
        <p class="mt-1 text-slate-500">{{ $customer->phone }} • {{ $customer->email }}</p>
        <div class="mt-5 flex gap-2">
            <a href="{{ route('customers.edit', $customer) }}" class="erp-btn-secondary">Edit</a>
            @if(auth()->user()->isAdmin() || auth()->user()->hasRole('cashier'))
                <a href="{{ route('pos.index') }}" class="erp-btn">Create Sale</a>
            @else
                <a href="{{ route('sales.index', ['customer_id' => $customer->id]) }}" class="erp-btn">View Sales</a>
            @endif
        </div>
        <div class="mt-6 grid gap-3">
            @foreach([
                ['Address', $customer->address],
                ['Loyalty Points', $customer->loyalty_points],
                ['Status', ucfirst($customer->status)],
                ['Total Sales', $customer->sales->count()],
            ] as $row)
                <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-950">
                    <div class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">{{ $row[0] }}</div>
                    <div class="mt-1 font-semibold">{{ $row[1] ?: '-' }}</div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="erp-card">
        <h2 class="mb-4 text-xl font-black">Purchase History</h2>
        <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-800">
            <table class="erp-table">
                <thead><tr><th>Invoice</th><th>Date</th><th>Cashier</th><th>Total</th></tr></thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($customer->sales->sortByDesc('sale_date') as $sale)
                        <tr>
                            <td><a class="font-black text-blue-600" href="{{ route('sales.invoice', $sale) }}">{{ $sale->invoice_number }}</a></td>
                            <td>{{ $sale->sale_date->format('Y-m-d H:i') }}</td>
                            <td>{{ $sale->user?->name }}</td>
                            <td>Rs.{{ number_format($sale->grand_total, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center">No sales yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
