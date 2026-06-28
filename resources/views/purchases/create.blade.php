@extends('layouts.app')

@section('title', 'New Purchase | Enterprise Grocery ERP')
@section('page-title', 'Create Purchase')

@section('content')
<div class="erp-card" x-data="purchaseForm({ products: @js($products), presetSupplier: @js(request('supplier_id')) })">
    <form method="POST" action="{{ route('purchases.store') }}" class="space-y-6">
        @csrf
        <div class="grid gap-5 lg:grid-cols-4">
            <div>
                <label class="erp-label">Supplier</label>
                <select class="erp-input" name="supplier_id" x-model="supplierId" required>
                    <option value="">Select supplier</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="erp-label">Supplier Invoice No</label>
                <input class="erp-input" name="supplier_invoice_number" value="{{ old('supplier_invoice_number') }}">
            </div>
            <div>
                <label class="erp-label">Purchase Date</label>
                <input class="erp-input" type="date" name="purchase_date" value="{{ old('purchase_date', now()->format('Y-m-d')) }}" required>
            </div>
            <div>
                <label class="erp-label">Payment Status</label>
                <select class="erp-input" name="payment_status">
                    <option value="paid">Paid</option>
                    <option value="partial">Partial</option>
                    <option value="unpaid">Unpaid</option>
                </select>
            </div>
            <div>
                <label class="erp-label">Paid Amount</label>
                <input class="erp-input" type="number" step="0.01" min="0" name="paid_amount" value="{{ old('paid_amount', 0) }}">
            </div>
            <div class="flex items-end">
                <label class="inline-flex items-center gap-3 rounded-2xl bg-slate-50 px-4 py-3 font-bold dark:bg-slate-950">
                    <input type="checkbox" name="receive_stock" value="1" checked class="rounded border-slate-300 text-blue-600">
                    Receive stock now
                </label>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 p-4 dark:border-slate-800">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-lg font-black">Purchase Items</h3>
                <button type="button" class="erp-btn-secondary px-4 py-2" @click="addRow()">Add row</button>
            </div>
            <template x-for="(row, index) in rows" :key="row.key">
                <div class="mb-3 grid gap-3 rounded-2xl bg-slate-50 p-3 lg:grid-cols-[1fr_140px_160px_160px_60px] dark:bg-slate-950">
                    <select class="erp-input" :name="`items[${index}][product_id]`" x-model="row.product_id" @change="syncPrice(row)" required>
                        <option value="">Select product</option>
                        <template x-for="product in products" :key="product.id">
                            <option :value="product.id" x-text="`${product.name} (${product.sku})`"></option>
                        </template>
                    </select>
                    <input class="erp-input" type="number" min="1" :name="`items[${index}][quantity]`" x-model.number="row.quantity" required>
                    <input class="erp-input" type="number" min="0" step="0.01" :name="`items[${index}][purchase_price]`" x-model.number="row.purchase_price" required>
                    <div class="rounded-2xl bg-white px-4 py-3 font-black dark:bg-slate-900">Rs.<span x-text="money(row.quantity * row.purchase_price)"></span></div>
                    <button type="button" class="rounded-2xl bg-rose-50 text-rose-600" @click="removeRow(index)" x-show="rows.length > 1"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </template>
            <div class="mt-4 flex justify-end text-2xl font-black">Total: Rs.<span x-text="money(total())"></span></div>
        </div>

        <div>
            <label class="erp-label">Notes</label>
            <textarea class="erp-input min-h-24" name="notes">{{ old('notes') }}</textarea>
        </div>

        <div class="flex gap-3">
            <button class="erp-btn">Save Purchase & Update Stock</button>
            <a href="{{ route('purchases.index') }}" class="erp-btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function purchaseForm({products, presetSupplier}) {
    return {
        products,
        supplierId: presetSupplier || '',
        rows: [{ key: Date.now(), product_id: '', quantity: 1, purchase_price: 0 }],
        addRow() { this.rows.push({ key: Date.now() + Math.random(), product_id: '', quantity: 1, purchase_price: 0 }); },
        removeRow(index) { this.rows.splice(index, 1); },
        syncPrice(row) {
            const product = this.products.find(product => product.id == row.product_id);
            if (product) row.purchase_price = Number(product.purchase_price);
        },
        total() { return this.rows.reduce((sum, row) => sum + (Number(row.quantity || 0) * Number(row.purchase_price || 0)), 0); },
        money(value) { return Number(value || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}); }
    }
}
</script>
@endpush
