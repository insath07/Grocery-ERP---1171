<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label class="erp-label">Customer Name</label>
        <input class="erp-input" name="name" value="{{ old('name', $customer?->name) }}" required>
    </div>
    <div>
        <label class="erp-label">Phone</label>
        <input class="erp-input" name="phone" value="{{ old('phone', $customer?->phone) }}">
    </div>
    <div>
        <label class="erp-label">Email</label>
        <input class="erp-input" type="email" name="email" value="{{ old('email', $customer?->email) }}">
    </div>
    <div>
        <label class="erp-label">Loyalty Points</label>
        <input class="erp-input" type="number" min="0" name="loyalty_points" value="{{ old('loyalty_points', $customer?->loyalty_points ?? 0) }}">
    </div>
    <div>
        <label class="erp-label">Status</label>
        <select class="erp-input" name="status">
            <option value="active" @selected(old('status', $customer?->status ?? 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $customer?->status) === 'inactive')>Inactive</option>
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="erp-label">Address</label>
        <textarea class="erp-input min-h-28" name="address">{{ old('address', $customer?->address) }}</textarea>
    </div>
</div>
