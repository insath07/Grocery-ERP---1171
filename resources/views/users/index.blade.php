@extends('layouts.app')

@section('title', 'Users | Enterprise Grocery ERP')
@section('page-title', 'User Management')

@section('content')
<div class="space-y-6">
    <div class="erp-card">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-2xl font-black">Users & Roles</h2>
                <p class="text-sm text-slate-500">Admin, Manager, and Cashier access with secure hashed passwords.</p>
            </div>
            <a href="{{ route('users.create') }}" class="erp-btn"><i class="fa-solid fa-user-plus"></i> Add User</a>
        </div>
        <form method="GET" class="mt-6 grid gap-3 md:grid-cols-[1fr_220px_auto]">
            <input class="erp-input" name="search" value="{{ request('search') }}" placeholder="Search name or email...">
            <select class="erp-input" name="role_id">
                <option value="">All roles</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" @selected(request('role_id') == $role->id)>{{ $role->name }}</option>
                @endforeach
            </select>
            <button class="erp-btn-secondary">Filter</button>
        </form>
    </div>
    <div class="erp-card overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="erp-table">
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last Login</th><th class="text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($users as $user)
                        <tr>
                            <td class="font-black">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role?->name }}</td>
                            <td><span class="rounded-full px-3 py-1 text-xs font-black {{ $user->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ ucfirst($user->status) }}</span></td>
                            <td>{{ $user->last_login_at?->diffForHumans() ?? '-' }}</td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('users.edit', $user) }}" class="erp-btn-secondary px-3 py-2"><i class="fa-solid fa-pen"></i></a>
                                    @if(auth()->id() !== $user->id)
                                        <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-xl bg-rose-50 px-3 py-2 text-rose-600 hover:bg-rose-100"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">No users found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 p-4 dark:border-slate-800">{{ $users->links() }}</div>
    </div>
</div>
@endsection
