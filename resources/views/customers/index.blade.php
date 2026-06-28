@extends('layouts.app')

@section('title', 'Customers | Enterprise Grocery ERP')
@section('page-title', 'Customer Management')

@section('content')
<div class="space-y-6">
    <div class="erp-card">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-2xl font-black">Customers</h2>
                <p class="text-sm text-slate-500">Optional customer profiles with purchase history and loyalty points.</p>
            </div>
            <a href="{{ route('customers.create') }}" class="erp-btn"><i class="fa-solid fa-plus"></i> Add Customer</a>
        </div>
        <form method="GET" class="mt-6 grid gap-3 md:grid-cols-[1fr_180px_auto]">
            <input class="erp-input" name="search" value="{{ request('search') }}" placeholder="Search name, phone, email...">
            <select class="erp-input" name="status">
                <option value="">All statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
            <button class="erp-btn-secondary">Filter</button>
        </form>
    </div>

    <div class="erp-card overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="erp-table">
                <thead><tr><th>Customer</th><th>Phone</th><th>Email</th><th>Sales</th><th>Loyalty</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($customers as $customer)
                        <tr>
                            <td><a href="{{ route('customers.show', $customer) }}" class="font-black text-blue-600">{{ $customer->name }}</a></td>
                            <td>{{ $customer->phone }}</td>
                            <td>{{ $customer->email }}</td>
                            <td class="font-black">{{ $customer->sales_count }}</td>
                            <td class="font-black">{{ $customer->loyalty_points }}</td>
                            <td><span class="rounded-full px-3 py-1 text-xs font-black {{ $customer->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ ucfirst($customer->status) }}</span></td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('customers.edit', $customer) }}" class="erp-btn-secondary px-3 py-2"><i class="fa-solid fa-pen"></i></a>
                                    <form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Delete this customer?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-xl bg-rose-50 px-3 py-2 text-rose-600 hover:bg-rose-100"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">No customers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 p-4 dark:border-slate-800">{{ $customers->links() }}</div>
    </div>
</div>
@endsection
