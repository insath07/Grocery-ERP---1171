<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; }
        .header { border-bottom: 2px solid #2563eb; padding-bottom: 16px; margin-bottom: 20px; }
        .title { font-size: 24px; font-weight: bold; }
        .muted { color: #64748b; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #0f172a; color: white; text-align: left; padding: 9px; }
        td { padding: 9px; border-bottom: 1px solid #e2e8f0; }
        .right { text-align: right; }
        .summary { width: 42%; margin-left: auto; margin-top: 18px; }
        .summary td { border: 0; }
        .total { font-size: 16px; font-weight: bold; color: #2563eb; }
        .footer { margin-top: 28px; text-align: center; background: #eff6ff; padding: 14px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">{{ $setting->shop_name }}</div>
        <div class="muted">{{ $setting->shop_address }}</div>
        <div class="muted">{{ $setting->shop_phone }} &bull; {{ $setting->shop_email }}</div>
        <h2>Invoice {{ $sale->invoice_number }}</h2>
        <div>Date: {{ $sale->sale_date->format('Y-m-d H:i') }} | Cashier: {{ $sale->user?->name }} | Customer: {{ $sale->customer?->name ?? 'Walk-in' }}</div>
    </div>
    <table>
        <thead><tr><th>Product</th><th>Qty</th><th class="right">Price</th><th class="right">Discount</th><th class="right">Tax</th><th class="right">Total</th></tr></thead>
        <tbody>
            @foreach($sale->items as $item)
                <tr>
                    <td>{{ $item->product?->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td class="right">{{ $setting->currency }}{{ number_format($item->unit_price, 2) }}</td>
                    <td class="right">{{ $setting->currency }}{{ number_format($item->discount_amount, 2) }}</td>
                    <td class="right">{{ $setting->currency }}{{ number_format($item->tax_amount, 2) }}</td>
                    <td class="right">{{ $setting->currency }}{{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <table class="summary">
        <tr><td>Subtotal</td><td class="right">{{ $setting->currency }}{{ number_format($sale->subtotal, 2) }}</td></tr>
        <tr><td>Discount</td><td class="right">{{ $setting->currency }}{{ number_format($sale->discount_amount, 2) }}</td></tr>
        <tr><td>Tax</td><td class="right">{{ $setting->currency }}{{ number_format($sale->tax_amount, 2) }}</td></tr>
        <tr class="total"><td>Grand Total</td><td class="right">{{ $setting->currency }}{{ number_format($sale->grand_total, 2) }}</td></tr>
        <tr><td>Paid</td><td class="right">{{ $setting->currency }}{{ number_format($sale->paid_amount, 2) }}</td></tr>
        <tr><td>Balance</td><td class="right">{{ $setting->currency }}{{ number_format($sale->balance_amount, 2) }}</td></tr>
    </table>
    <div class="footer">{{ $setting->invoice_footer_message }}</div>
</body>
</html>
