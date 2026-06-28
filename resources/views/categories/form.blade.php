<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label class="erp-label">Category Name</label>
        <input class="erp-input" name="name" value="{{ old('name', $category?->name) }}" required>
    </div>
    <div>
        <label class="erp-label">Status</label>
        <select class="erp-input" name="status" required>
            <option value="active" @selected(old('status', $category?->status ?? 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $category?->status) === 'inactive')>Inactive</option>
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="erp-label">Description</label>
        <textarea class="erp-input min-h-32" name="description">{{ old('description', $category?->description) }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="erp-label">Category Image</label>
        <input class="erp-input" type="file" name="image" accept="image/*">
        @if($category?->image)
            <img src="{{ Storage::url($category->image) }}" class="mt-3 h-20 w-20 rounded-2xl object-cover" alt="">
        @endif
    </div>
</div>
