@extends('layouts.app')

@section('title', $sale->invoice_number.' | 80mm Receipt')
@section('page-title', 'Sale Receipt')

@php
    $amountDue = max((float) $sale->grand_total - (float) $sale->paid_amount, 0);
    $changeAmount = max((float) $sale->paid_amount - (float) $sale->grand_total, 0);
@endphp

@push('styles')
<style>
    .thermal-receipt {
        width: 80mm;
        max-width: 100%;
        box-sizing: border-box;
        color: #111827;
    }

    .receipt-rule {
        border-top: 1px dashed #64748b;
    }

    @media print {
        @page {
            size: 80mm auto;
            margin: 0;
        }

        html,
        body {
            width: 80mm !important;
            min-width: 80mm !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
        }

        body * {
            visibility: hidden !important;
        }

        .thermal-receipt,
        .thermal-receipt * {
            visibility: visible !important;
        }

        .thermal-receipt {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            width: 80mm !important;
            max-width: none !important;
            margin: 0 !important;
            padding: 4mm !important;
            border: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            background: #fff !important;
            color: #000 !important;
            font-family: "Courier New", Courier, monospace !important;
            font-size: 10.5pt !important;
            line-height: 1.25 !important;
        }

        .thermal-receipt .receipt-logo {
            filter: grayscale(1);
        }
    }
</style>
@endpush

@section('content')
<div class="mx-auto max-w-3xl space-y-5">
    <div class="print:hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-3xl border border-blue-100 bg-blue-50 p-4 text-blue-950 dark:border-blue-900/60 dark:bg-blue-950/40 dark:text-blue-100">
            <div>
                <div class="font-black"><i class="fa-solid fa-receipt mr-2"></i>Standard 80mm thermal receipt</div>
                <div class="mt-1 text-sm opacity-75">Printer settings: 80mm paper, no margins, 100% scale.</div>
            </div>
            <span class="rounded-full bg-white px-3 py-1 text-xs font-black text-blue-700 shadow-sm dark:bg-slate-900 dark:text-blue-300">Ready</span>
        </div>

        <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <button type="button" onclick="printReceipt()" class="erp-btn"><i class="fa-solid fa-print"></i> Print 80mm Receipt</button>
            <a href="{{ route('pos.index') }}" class="erp-btn-secondary"><i class="fa-solid fa-plus"></i> New Sale</a>
            <a href="{{ route('sales.pdf', $sale) }}" class="erp-btn-secondary"><i class="fa-solid fa-file-pdf"></i> A4 PDF</a>
            <a href="{{ route('sales.index') }}" class="erp-btn-secondary"><i class="fa-solid fa-clock-rotate-left"></i> Sales History</a>
        </div>
    </div>

    <article class="thermal-receipt mx-auto rounded-3xl bg-white p-5 font-mono text-[13px] shadow-2xl shadow-slate-300/70 sm:p-7 print:shadow-none" aria-label="80mm sale receipt">
        <header class="text-center">
            @if($setting->shop_logo)
                <img src="{{ Storage::url($setting->shop_logo) }}" class="receipt-logo mx-auto mb-2 h-14 w-14 object-contain" alt="{{ $setting->shop_name }} logo">
            @endif
            <h2 class="text-xl font-black leading-tight">{{ $setting->shop_name }}</h2>
            @if($setting->shop_address)
                <p class="mt-1 leading-snug">{{ $setting->shop_address }}</p>
            @endif
            @if($setting->shop_phone)
                <p>Tel: {{ $setting->shop_phone }}</p>
            @endif
            @if($setting->shop_email)
                <p>{{ $setting->shop_email }}</p>
            @endif
            <div class="receipt-rule mt-3 pt-2 text-base font-black tracking-[0.25em]">SALE RECEIPT</div>
        </header>

        <section class="receipt-rule mt-2 space-y-1 pt-2">
            <div class="flex justify-between gap-3"><span>Receipt</span><strong class="text-right">{{ $sale->invoice_number }}</strong></div>
            <div class="flex justify-between gap-3"><span>Date</span><strong class="text-right">{{ $sale->sale_date->format('d/m/Y h:i A') }}</strong></div>
            <div class="flex justify-between gap-3"><span>Cashier</span><strong class="text-right">{{ $sale->user?->name ?? 'Staff' }}</strong></div>
            <div class="flex justify-between gap-3"><span>Customer</span><strong class="text-right">{{ $sale->customer?->name ?? 'Walk-in' }}</strong></div>
        </section>

        <section class="receipt-rule mt-2 pt-2">
            <div class="grid grid-cols-[1fr_auto] gap-3 pb-1 font-black uppercase">
                <span>Item</span>
                <span>Amount</span>
            </div>

            @foreach($sale->items as $item)
                <div class="border-t border-dotted border-slate-300 py-2 first:border-t-0">
                    <div class="font-black leading-tight">{{ $item->product?->name ?? 'Product' }}</div>
                    <div class="mt-1 flex items-start justify-between gap-3">
                        <div>
                            {{ $item->quantity }} x {{ $setting->currency }}{{ number_format($item->unit_price, 2) }}
                            @if((float) $item->discount_amount > 0)
                                <div>Discount: -{{ $setting->currency }}{{ number_format($item->discount_amount, 2) }}</div>
                            @endif
                            @if((float) $item->tax_amount > 0)
                                <div>Tax: {{ $setting->currency }}{{ number_format($item->tax_amount, 2) }}</div>
                            @endif
                        </div>
                        <strong>{{ $setting->currency }}{{ number_format($item->line_total, 2) }}</strong>
                    </div>
                </div>
            @endforeach
        </section>

        <section class="receipt-rule space-y-1 pt-2">
            <div class="flex justify-between"><span>Subtotal</span><strong>{{ $setting->currency }}{{ number_format($sale->subtotal, 2) }}</strong></div>
            @if((float) $sale->discount_amount > 0)
                <div class="flex justify-between"><span>Discount</span><strong>-{{ $setting->currency }}{{ number_format($sale->discount_amount, 2) }}</strong></div>
            @endif
            @if((float) $sale->tax_amount > 0)
                <div class="flex justify-between"><span>Tax</span><strong>{{ $setting->currency }}{{ number_format($sale->tax_amount, 2) }}</strong></div>
            @endif
            <div class="mt-2 flex justify-between border-y-2 border-black py-2 text-lg font-black"><span>TOTAL</span><span>{{ $setting->currency }}{{ number_format($sale->grand_total, 2) }}</span></div>
            <div class="flex justify-between pt-1"><span>Payment</span><strong>{{ strtoupper($sale->payment_method) }}</strong></div>
            <div class="flex justify-between"><span>Paid</span><strong>{{ $setting->currency }}{{ number_format($sale->paid_amount, 2) }}</strong></div>
            @if($changeAmount > 0)
                <div class="flex justify-between text-base font-black"><span>CHANGE</span><span>{{ $setting->currency }}{{ number_format($changeAmount, 2) }}</span></div>
            @elseif($amountDue > 0)
                <div class="flex justify-between text-base font-black"><span>AMOUNT DUE</span><span>{{ $setting->currency }}{{ number_format($amountDue, 2) }}</span></div>
            @endif
        </section>

        <footer class="receipt-rule mt-3 pt-3 text-center">
            <p class="font-black">{{ $setting->invoice_footer_message }}</p>
            <p class="mt-2 text-[11px]">Keep this receipt for returns and exchanges.</p>
            <div class="mt-3 border-t border-dashed border-black pt-2 text-[10px]">Powered by Enterprise Grocery ERP</div>
        </footer>
    </article>
</div>
@endsection

@push('scripts')
<script>
    function printReceipt() {
        window.print();
    }

    @if(request()->boolean('print'))
        window.addEventListener('load', () => window.setTimeout(printReceipt, 450), { once: true });
    @endif
</script>
@endpush
