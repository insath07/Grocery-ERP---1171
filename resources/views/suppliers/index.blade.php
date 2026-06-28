@extends('layouts.app')

@section('title', 'Suppliers | Enterprise Grocery ERP')
@section('page-title', 'Supplier Management')

@section('content')
<div class="space-y-6">
    <div class="erp-card">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-2xl font-black">Suppliers</h2>
                <p class="text-sm text-slate-500">Manage vendors, balances, and purchase histories.</p>
            </div>
            <a href="{{ route('suppliers.create') }}" class="erp-btn"><i class="fa-solid fa-plus"></i> Add Supplier</a>
        </div>
        <form method="GET" class="mt-6 grid gap-3 md:grid-cols-[1fr_180px_auto]">
            <input class="erp-input" name="search" value="{{ request('search') }}" placeholder="Search supplier, company, phone...">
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
                <thead><tr><th>Supplier</th><th>Contact</th><th>Terms</th><th>Purchases</th><th>Balance</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($suppliers as $supplier)
                        <tr>
                            <td>
                                <a href="{{ route('suppliers.show', $supplier) }}" class="font-black text-blue-600">{{ $supplier->name }}</a>
                                <div class="text-xs text-slate-500">{{ $supplier->company_name }}</div>
                            </td>
                            <td>{{ $supplier->phone }}<div class="text-xs text-slate-500">{{ $supplier->email }}</div></td>
                            <td>{{ $supplier->payment_terms ?: '-' }}</td>
                            <td class="font-black">{{ $supplier->purchases_count }}</td>
                            <td class="font-black">Rs.{{ number_format($supplier->outstanding_balance, 2) }}</td>
                            <td><span class="rounded-full px-3 py-1 text-xs font-black {{ $supplier->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ ucfirst($supplier->status) }}</span></td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('suppliers.edit', $supplier) }}" class="erp-btn-secondary px-3 py-2"><i class="fa-solid fa-pen"></i></a>
                                    <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" onsubmit="return confirm('Delete this supplier?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-xl bg-rose-50 px-3 py-2 text-rose-600 hover:bg-rose-100"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">No suppliers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 p-4 dark:border-slate-800">{{ $suppliers->links() }}</div>
    </div>
</div>
@endsection
