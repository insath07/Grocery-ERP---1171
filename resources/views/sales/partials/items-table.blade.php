<div class="erp-card overflow-hidden p-0">
    <div class="overflow-x-auto">
        <table class="erp-table">
            <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Discount</th><th>Tax</th><th>Total</th></tr></thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach($sale->items as $item)
                    <tr>
                        <td>{{ $item->product?->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rs.{{ number_format($item->unit_price, 2) }}</td>
                        <td>Rs.{{ number_format($item->discount_amount, 2) }}</td>
                        <td>Rs.{{ number_format($item->tax_amount, 2) }}</td>
                        <td class="font-black">Rs.{{ number_format($item->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-slate-50 font-black dark:bg-slate-950">
                <tr><td colspan="5" class="px-4 py-3 text-right">Subtotal</td><td class="px-4 py-3">Rs.{{ number_format($sale->subtotal, 2) }}</td></tr>
                <tr><td colspan="5" class="px-4 py-3 text-right">Discount</td><td class="px-4 py-3">Rs.{{ number_format($sale->discount_amount, 2) }}</td></tr>
                <tr><td colspan="5" class="px-4 py-3 text-right">Tax</td><td class="px-4 py-3">Rs.{{ number_format($sale->tax_amount, 2) }}</td></tr>
                <tr><td colspan="5" class="px-4 py-3 text-right">Grand Total</td><td class="px-4 py-3 text-blue-600">Rs.{{ number_format($sale->grand_total, 2) }}</td></tr>
            </tfoot>
        </table>
    </div>
</div>
