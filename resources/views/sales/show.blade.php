@extends('layouts.app')

@section('title', $sale->invoice_number.' | Sale')
@section('page-title', 'Sale Details')

@section('content')
<div class="space-y-6">
    <div class="erp-card flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h2 class="text-3xl font-black">{{ $sale->invoice_number }}</h2>
            <p class="text-slate-500">{{ $sale->customer?->name ?? 'Walk-in Customer' }} &bull; {{ $sale->sale_date->format('Y-m-d H:i') }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('sales.invoice', $sale) }}" class="erp-btn">80mm Receipt</a>
            <a href="{{ route('sales.pdf', $sale) }}" class="erp-btn-secondary">Download PDF</a>
        </div>
    </div>
    @include('sales.partials.items-table', ['sale' => $sale])
</div>
@endsection
