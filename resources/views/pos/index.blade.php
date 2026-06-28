@extends('layouts.app')

@section('title', 'POS Billing | Enterprise Grocery ERP')
@section('page-title', 'POS Billing')

@section('content')
<div
    x-data="posBilling({
        products: @js($products),
        taxDefault: @js((float) $setting->tax_percentage),
        currency: @js($setting->currency)
    })"
    x-init="$nextTick(() => $refs.search.focus())"
    class="grid gap-6 xl:grid-cols-[1.1fr_.9fr]"
>
    <div class="space-y-6">
        <div class="erp-card">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-black">Find Product</h2>
                    <p class="text-sm text-slate-500">Scan a barcode or search by product name/SKU, then press Enter.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="hidden rounded-full bg-emerald-100 px-3 py-2 text-xs font-black text-emerald-700 sm:inline-flex">
                        <i class="fa-solid fa-barcode mr-2"></i>Scanner ready
                    </span>
                    <a href="{{ route('pos.today') }}" class="erp-btn-secondary">Today Sales</a>
                </div>
            </div>

            <div class="relative mt-5">
                <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input
                    x-ref="search"
                    class="erp-input py-4 pl-11 text-base"
                    x-model.debounce.250ms="search"
                    @input="remoteSearch()"
                    @keydown.enter.prevent="addBestMatch()"
                    placeholder="Scan barcode or type product name..."
                    autocomplete="off"
                >
            </div>

            <div class="mt-5 grid max-h-[34rem] gap-3 overflow-y-auto pr-1 md:grid-cols-2">
                <template x-for="product in filteredProducts()" :key="product.id">
                    <button type="button" @click="add(product)" class="rounded-3xl border border-slate-200 bg-white p-4 text-left transition hover:border-blue-300 hover:shadow-lg dark:border-slate-800 dark:bg-slate-950">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="font-black" x-text="product.name"></div>
                                <div class="mt-1 text-xs text-slate-500">
                                    <span x-text="product.sku"></span>
                                    <span aria-hidden="true"> &bull; </span>
                                    <span x-text="product.barcode || 'No barcode'"></span>
                                </div>
                            </div>
                            <div class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-black text-emerald-700" x-text="product.quantity"></div>
                        </div>
                        <div class="mt-3 font-black text-blue-600"><span x-text="currency"></span><span x-text="money(product.selling_price || product.price)"></span></div>
                    </button>
                </template>
            </div>

            <div x-show="filteredProducts().length === 0" class="mt-5 rounded-3xl border border-dashed border-slate-300 p-8 text-center text-slate-500 dark:border-slate-700">
                No matching in-stock products found.
            </div>
        </div>

        <div class="erp-card">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-xl font-black">Recent Sales</h2>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Today</span>
            </div>
            <div class="space-y-2">
                @forelse($todaySales as $sale)
                    <a href="{{ route('sales.invoice', $sale) }}" class="flex items-center justify-between rounded-2xl border border-slate-200 p-3 transition hover:border-blue-300 dark:border-slate-800">
                        <span class="font-black text-blue-600">{{ $sale->invoice_number }}</span>
                        <span class="font-bold">{{ $setting->currency }}{{ number_format($sale->grand_total, 2) }}</span>
                    </a>
                @empty
                    <p class="text-sm text-slate-500">No sales today yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <form
        method="POST"
        action="{{ route('pos.store') }}"
        class="erp-card h-fit space-y-5 xl:sticky xl:top-24"
        @submit="submitting = true"
    >
        @csrf
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-black">Current Cart</h2>
                <p class="text-sm text-slate-500"><span x-text="cart.length"></span> item lines</p>
            </div>
            <button type="button" class="rounded-xl px-3 py-2 text-sm font-black text-rose-600 transition hover:bg-rose-50" @click="clearCart()" x-show="cart.length">
                <i class="fa-solid fa-trash-can mr-1"></i> Clear
            </button>
        </div>

        <div class="max-h-[30rem] space-y-3 overflow-y-auto pr-1">
            <template x-if="cart.length === 0">
                <div class="rounded-3xl border border-dashed border-slate-300 p-8 text-center text-slate-500 dark:border-slate-700">
                    <i class="fa-solid fa-basket-shopping mb-3 block text-3xl text-slate-300"></i>
                    Scan or select a product to start billing.
                </div>
            </template>

            <template x-for="(item, index) in cart" :key="item.id">
                <div class="rounded-3xl bg-slate-50 p-4 dark:bg-slate-950">
                    <input type="hidden" :name="`items[${index}][product_id]`" :value="item.id">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="font-black" x-text="item.name"></div>
                            <div class="text-xs text-slate-500">
                                <span x-text="currency"></span><span x-text="money(item.price)"></span>
                                <span aria-hidden="true"> &bull; </span>
                                Stock <span x-text="item.stock"></span>
                            </div>
                        </div>
                        <button type="button" class="rounded-lg p-2 text-rose-600 hover:bg-rose-100" @click="remove(index)" aria-label="Remove item"><i class="fa-solid fa-trash"></i></button>
                    </div>

                    <div class="mt-3 grid grid-cols-3 gap-2">
                        <div>
                            <label class="text-xs font-bold text-slate-500">Quantity</label>
                            <input class="erp-input py-2" type="number" min="1" :max="item.stock" :name="`items[${index}][quantity]`" x-model.number="item.quantity" @input="syncExactPayment()">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-500">Discount %</label>
                            <input class="erp-input py-2" type="number" min="0" max="100" step="0.01" :name="`items[${index}][discount]`" x-model.number="item.discount" @input="syncExactPayment()">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-500">Tax %</label>
                            <input class="erp-input py-2" type="number" min="0" max="100" step="0.01" :name="`items[${index}][tax]`" x-model.number="item.tax" @input="syncExactPayment()">
                        </div>
                    </div>
                    <div class="mt-3 text-right font-black"><span x-text="currency"></span><span x-text="money(lineTotal(item))"></span></div>
                </div>
            </template>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="erp-label">Customer</label>
                <select class="erp-input" name="customer_id">
                    <option value="">Walk-in customer</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }} - {{ $customer->phone }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="erp-label">Payment Method</label>
                <select class="erp-input" name="payment_method" x-model="paymentMethod" @change="setExactPayment()">
                    <option value="cash">Cash</option>
                    <option value="card">Card</option>
                    <option value="qr">QR</option>
                </select>
            </div>
        </div>

        <div class="rounded-3xl bg-gradient-to-br from-slate-950 to-blue-950 p-5 text-white">
            <div class="flex justify-between py-1"><span>Subtotal</span><strong><span x-text="currency"></span><span x-text="money(subtotal())"></span></strong></div>
            <div class="flex justify-between py-1"><span>Discount</span><strong>-<span x-text="currency"></span><span x-text="money(discount())"></span></strong></div>
            <div class="flex justify-between py-1"><span>Tax</span><strong><span x-text="currency"></span><span x-text="money(tax())"></span></strong></div>
            <div class="mt-3 flex justify-between border-t border-white/15 pt-3 text-2xl font-black"><span>Total</span><span><span x-text="currency"></span><span x-text="money(grandTotal())"></span></span></div>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <label class="erp-label mb-2">Amount Received</label>
                    <button type="button" class="mb-2 text-xs font-black text-blue-600" @click="setExactPayment()">Exact amount</button>
                </div>
                <input class="erp-input text-lg font-black" type="number" step="0.01" min="0" name="paid_amount" x-model.number="paidAmount" required>
            </div>
            <div>
                <label class="erp-label" x-text="paymentDifference() >= 0 ? 'Change to Customer' : 'Amount Due'"></label>
                <div
                    class="rounded-2xl px-4 py-3 text-lg font-black"
                    :class="paymentDifference() >= 0 ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300'"
                >
                    <span x-text="currency"></span><span x-text="money(Math.abs(paymentDifference()))"></span>
                </div>
            </div>
        </div>

        <details class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
            <summary class="cursor-pointer text-sm font-black">Optional sale note</summary>
            <textarea class="erp-input mt-3 min-h-20" name="notes" placeholder="Add a note only when needed"></textarea>
        </details>

        <button
            type="submit"
            class="erp-btn w-full py-4 text-base"
            :disabled="cart.length === 0 || submitting"
            :class="cart.length === 0 || submitting ? 'cursor-not-allowed opacity-50' : ''"
        >
            <i class="fa-solid" :class="submitting ? 'fa-spinner fa-spin' : 'fa-print'"></i>
            <span x-text="submitting ? 'Saving sale...' : 'Complete Sale & Print 80mm Receipt'"></span>
        </button>

        <p class="text-center text-xs text-slate-500">The print dialog opens automatically after the sale is saved.</p>
    </form>
</div>
@endsection

@push('scripts')
<script>
function posBilling({ products, taxDefault, currency }) {
    return {
        initialProducts: products,
        products,
        currency,
        search: '',
        cart: [],
        paidAmount: 0,
        paymentMethod: 'cash',
        submitting: false,
        keepExactPayment: true,

        filteredProducts() {
            const term = this.search.trim().toLowerCase();

            return this.products.filter(product =>
                !term
                || product.name.toLowerCase().includes(term)
                || product.sku.toLowerCase().includes(term)
                || String(product.barcode || '').includes(term)
            ).slice(0, 20);
        },

        async remoteSearch() {
            if (this.search.trim().length < 2) {
                this.products = this.initialProducts;
                return;
            }

            try {
                const response = await fetch(`{{ route('pos.search') }}?q=${encodeURIComponent(this.search.trim())}`);
                if (response.ok) this.products = await response.json();
            } catch (error) {
                console.warn('Product search is temporarily unavailable.', error);
            }
        },

        async addBestMatch() {
            let match = this.filteredProducts()[0];

            if (!match && this.search.trim()) {
                await this.remoteSearch();
                match = this.filteredProducts()[0];
            }

            if (match) this.add(match);
        },

        add(product) {
            const existing = this.cart.find(item => item.id === product.id);
            const price = Number(product.selling_price || product.price);

            if (existing) {
                if (existing.quantity < existing.stock) existing.quantity++;
            } else {
                this.cart.push({
                    id: product.id,
                    name: product.name,
                    price,
                    stock: Number(product.quantity),
                    quantity: 1,
                    discount: Number(product.discount || 0),
                    tax: Number(product.tax || taxDefault || 0),
                });
            }

            this.search = '';
            this.products = this.initialProducts;
            this.setExactPayment();
            this.$nextTick(() => this.$refs.search.focus());
        },

        remove(index) {
            this.cart.splice(index, 1);
            this.setExactPayment();
            this.$nextTick(() => this.$refs.search.focus());
        },

        clearCart() {
            this.cart = [];
            this.paidAmount = 0;
            this.$nextTick(() => this.$refs.search.focus());
        },

        syncExactPayment() {
            this.$nextTick(() => this.setExactPayment());
        },

        setExactPayment() {
            this.paidAmount = Number(this.grandTotal().toFixed(2));
        },

        lineSubtotal(item) { return Number(item.quantity || 0) * item.price; },
        lineDiscount(item) { return this.lineSubtotal(item) * (Number(item.discount || 0) / 100); },
        lineTax(item) { return (this.lineSubtotal(item) - this.lineDiscount(item)) * (Number(item.tax || 0) / 100); },
        lineTotal(item) { return this.lineSubtotal(item) - this.lineDiscount(item) + this.lineTax(item); },
        subtotal() { return this.cart.reduce((sum, item) => sum + this.lineSubtotal(item), 0); },
        discount() { return this.cart.reduce((sum, item) => sum + this.lineDiscount(item), 0); },
        tax() { return this.cart.reduce((sum, item) => sum + this.lineTax(item), 0); },
        grandTotal() { return this.subtotal() - this.discount() + this.tax(); },
        paymentDifference() { return Number(this.paidAmount || 0) - this.grandTotal(); },
        money(value) { return Number(value || 0).toLocaleString('en-LK', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); },
    };
}
</script>
@endpush
