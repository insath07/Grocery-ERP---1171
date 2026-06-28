<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label class="erp-label">Name</label>
        <input class="erp-input" name="name" value="{{ old('name', $user?->name) }}" required>
    </div>
    <div>
        <label class="erp-label">Email</label>
        <input class="erp-input" type="email" name="email" value="{{ old('email', $user?->email) }}" required>
    </div>
    <div>
        <label class="erp-label">Phone</label>
        <input class="erp-input" name="phone" value="{{ old('phone', $user?->phone) }}">
    </div>
    <div>
        <label class="erp-label">Role</label>
        <select class="erp-input" name="role_id" required>
            @foreach($roles as $role)
                <option value="{{ $role->id }}" @selected(old('role_id', $user?->role_id) == $role->id)>{{ $role->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="erp-label">Status</label>
        <select class="erp-input" name="status">
            <option value="active" @selected(old('status', $user?->status ?? 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $user?->status) === 'inactive')>Inactive</option>
        </select>
    </div>
    <div></div>
    <div>
        <label class="erp-label">{{ $user ? 'New Password (optional)' : 'Password' }}</label>
        <input class="erp-input" type="password" name="password" @required(!$user)>
    </div>
    <div>
        <label class="erp-label">Confirm Password</label>
        <input class="erp-input" type="password" name="password_confirmation" @required(!$user)>
    </div>
</div>
