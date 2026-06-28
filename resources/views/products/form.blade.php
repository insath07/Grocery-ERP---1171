<div class="grid gap-5 lg:grid-cols-4">
    <div class="lg:col-span-2">
        <label class="erp-label">Product Name</label>
        <input class="erp-input" name="name" value="{{ old('name', $product?->name) }}" required>
    </div>
    <div>
        <label class="erp-label">SKU</label>
        <input class="erp-input" name="sku" value="{{ old('sku', $product?->sku) }}" required>
    </div>
    <div>
        <label class="erp-label">Barcode</label>
        <input class="erp-input" name="barcode" value="{{ old('barcode', $product?->barcode) }}">
    </div>
    <div>
        <label class="erp-label">Category</label>
        <select class="erp-input" name="category_id">
            <option value="">No category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="erp-label">Supplier</label>
        <select class="erp-input" name="supplier_id">
            <option value="">No supplier</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}" @selected(old('supplier_id', $product?->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="erp-label">Purchase Price</label>
        <input class="erp-input" type="number" step="0.01" min="0" name="purchase_price" value="{{ old('purchase_price', $product?->purchase_price ?? 0) }}" required>
    </div>
    <div>
        <label class="erp-label">Selling Price</label>
        <input class="erp-input" type="number" step="0.01" min="0" name="selling_price" value="{{ old('selling_price', $product?->selling_price ?? 0) }}" required>
    </div>
    <div>
        <label class="erp-label">Quantity</label>
        <input class="erp-input" type="number" min="0" name="quantity" value="{{ old('quantity', $product?->quantity ?? 0) }}" required>
    </div>
    <div>
        <label class="erp-label">Minimum Stock</label>
        <input class="erp-input" type="number" min="0" name="minimum_stock_level" value="{{ old('minimum_stock_level', $product?->minimum_stock_level ?? 5) }}" required>
    </div>
    <div>
        <label class="erp-label">Discount %</label>
        <input class="erp-input" type="number" step="0.01" min="0" max="100" name="discount" value="{{ old('discount', $product?->discount ?? 0) }}">
    </div>
    <div>
        <label class="erp-label">Tax %</label>
        <input class="erp-input" type="number" step="0.01" min="0" max="100" name="tax" value="{{ old('tax', $product?->tax ?? 0) }}">
    </div>
    <div>
        <label class="erp-label">Expiry Date</label>
        <input class="erp-input" type="date" name="expiry_date" value="{{ old('expiry_date', $product?->expiry_date?->format('Y-m-d')) }}">
    </div>
    <div>
        <label class="erp-label">Status</label>
        <select class="erp-input" name="status">
            <option value="active" @selected(old('status', $product?->status ?? 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $product?->status) === 'inactive')>Inactive</option>
        </select>
    </div>
    <div class="lg:col-span-2">
        <label class="erp-label">Product Image</label>
        <input class="erp-input" type="file" name="image" accept="image/*">
        @if($product?->image)
            <img src="{{ Storage::url($product->image) }}" class="mt-3 h-20 w-20 rounded-2xl object-cover" alt="">
        @endif
    </div>
    <div class="lg:col-span-4">
        <label class="erp-label">Description</label>
        <textarea class="erp-input min-h-32" name="description">{{ old('description', $product?->description) }}</textarea>
    </div>
</div>
