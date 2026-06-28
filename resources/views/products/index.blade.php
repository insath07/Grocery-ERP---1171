@extends('layouts.app')

@section('title', 'Products | Enterprise Grocery ERP')
@section('page-title', 'Product Management')

@section('content')
<div class="space-y-6">
    <div class="erp-card">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-2xl font-black">Products</h2>
                <p class="text-sm text-slate-500">Search by name, SKU, barcode, category, supplier, stock status, price, and expiry.</p>
            </div>
            <a href="{{ route('products.create') }}" class="erp-btn"><i class="fa-solid fa-plus"></i> Add Product</a>
        </div>
        <form class="mt-6 grid gap-3 lg:grid-cols-4 xl:grid-cols-8" method="GET">
            <input class="erp-input xl:col-span-2" name="search" value="{{ request('search') }}" placeholder="Name, SKU, barcode...">
            <select class="erp-input" name="category_id">
                <option value="">Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select class="erp-input" name="supplier_id">
                <option value="">Supplier</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected(request('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                @endforeach
            </select>
            <select class="erp-input" name="stock_status">
                <option value="">Stock</option>
                <option value="low" @selected(request('stock_status') === 'low')>Low stock</option>
                <option value="out" @selected(request('stock_status') === 'out')>Out of stock</option>
            </select>
            <input class="erp-input" type="number" step="0.01" name="min_price" value="{{ request('min_price') }}" placeholder="Min price">
            <input class="erp-input" type="number" step="0.01" name="max_price" value="{{ request('max_price') }}" placeholder="Max price">
            <button class="erp-btn-secondary">Filter</button>
        </form>
    </div>

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse($products as $product)
            <div class="erp-card">
                <div class="flex gap-4">
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-3xl bg-gradient-to-br from-blue-50 to-sky-100 text-blue-600 dark:from-blue-950 dark:to-slate-900">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" class="h-20 w-20 rounded-3xl object-cover" alt="">
                        @else
                            <i class="fa-solid fa-box-open text-2xl"></i>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('products.show', $product) }}" class="block truncate text-lg font-black text-slate-950 hover:text-blue-600 dark:text-white">{{ $product->name }}</a>
                        <div class="mt-1 text-sm text-slate-500">{{ $product->sku }} • {{ $product->barcode ?? 'No barcode' }}</div>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600 dark:bg-slate-800 dark:text-slate-200">{{ $product->category?->name ?? 'Uncategorized' }}</span>
                            @if($product->quantity === 0)
                                <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-black text-rose-700">Out</span>
                            @elseif($product->quantity <= $product->minimum_stock_level)
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-black text-amber-700">Low</span>
                            @else
                                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-black text-emerald-700">In stock</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="mt-5 grid grid-cols-3 gap-3 text-center">
                    <div class="rounded-2xl bg-slate-50 p-3 dark:bg-slate-950">
                        <div class="text-xs text-slate-500">Stock</div>
                        <div class="font-black">{{ $product->quantity }}</div>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-3 dark:bg-slate-950">
                        <div class="text-xs text-slate-500">Cost</div>
                        <div class="font-black">Rs.{{ number_format($product->purchase_price, 0) }}</div>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-3 dark:bg-slate-950">
                        <div class="text-xs text-slate-500">Price</div>
                        <div class="font-black">Rs.{{ number_format($product->selling_price, 0) }}</div>
                    </div>
                </div>
                <div class="mt-5 flex gap-2">
                    <a href="{{ route('products.show', $product) }}" class="erp-btn-secondary flex-1 px-3 py-2">Details</a>
                    <a href="{{ route('products.edit', $product) }}" class="erp-btn-secondary flex-1 px-3 py-2">Edit</a>
                    <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button class="w-full rounded-2xl bg-rose-50 px-3 py-2 text-sm font-black text-rose-600 hover:bg-rose-100">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="erp-card md:col-span-2 xl:col-span-3 text-center">No products found.</div>
        @endforelse
    </div>

    <div>{{ $products->links() }}</div>
</div>
@endsection
