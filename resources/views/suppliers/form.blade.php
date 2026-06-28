<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label class="erp-label">Supplier Name</label>
        <input class="erp-input" name="name" value="{{ old('name', $supplier?->name) }}" required>
    </div>
    <div>
        <label class="erp-label">Company Name</label>
        <input class="erp-input" name="company_name" value="{{ old('company_name', $supplier?->company_name) }}">
    </div>
    <div>
        <label class="erp-label">Phone</label>
        <input class="erp-input" name="phone" value="{{ old('phone', $supplier?->phone) }}">
    </div>
    <div>
        <label class="erp-label">Email</label>
        <input class="erp-input" type="email" name="email" value="{{ old('email', $supplier?->email) }}">
    </div>
    <div>
        <label class="erp-label">Payment Terms</label>
        <input class="erp-input" name="payment_terms" value="{{ old('payment_terms', $supplier?->payment_terms) }}" placeholder="Net 14, COD...">
    </div>
    <div>
        <label class="erp-label">Outstanding Balance</label>
        <input class="erp-input" type="number" step="0.01" min="0" name="outstanding_balance" value="{{ old('outstanding_balance', $supplier?->outstanding_balance ?? 0) }}">
    </div>
    <div>
        <label class="erp-label">Status</label>
        <select class="erp-input" name="status">
            <option value="active" @selected(old('status', $supplier?->status ?? 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $supplier?->status) === 'inactive')>Inactive</option>
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="erp-label">Address</label>
        <textarea class="erp-input min-h-28" name="address">{{ old('address', $supplier?->address) }}</textarea>
    </div>
</div>
