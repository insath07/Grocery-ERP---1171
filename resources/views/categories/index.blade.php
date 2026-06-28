@extends('layouts.app')

@section('title', 'Categories | Enterprise Grocery ERP')
@section('page-title', 'Category Management')

@section('content')
<div class="space-y-6">
    <div class="erp-card">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-2xl font-black">Categories</h2>
                <p class="text-sm text-slate-500">Organize products, filter stock, and track category-level product counts.</p>
            </div>
            <a href="{{ route('categories.create') }}" class="erp-btn"><i class="fa-solid fa-plus"></i> Add Category</a>
        </div>
        <form class="mt-6 grid gap-3 md:grid-cols-[1fr_180px_auto]" method="GET">
            <input class="erp-input" name="search" value="{{ request('search') }}" placeholder="Search category name...">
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
                <thead><tr><th>Category</th><th>Description</th><th>Status</th><th>Products</th><th class="text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($categories as $category)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-950">
                                        @if($category->image)
                                            <img src="{{ Storage::url($category->image) }}" class="h-11 w-11 rounded-2xl object-cover" alt="">
                                        @else
                                            <i class="fa-solid fa-layer-group"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-black">{{ $category->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $category->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="max-w-md">{{ Str::limit($category->description, 90) }}</td>
                            <td><span class="rounded-full px-3 py-1 text-xs font-black {{ $category->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ ucfirst($category->status) }}</span></td>
                            <td class="font-black">{{ $category->products_count }}</td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('categories.edit', $category) }}" class="erp-btn-secondary px-3 py-2"><i class="fa-solid fa-pen"></i></a>
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Delete this category? Products will keep their records but lose this category link.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-xl bg-rose-50 px-3 py-2 text-rose-600 hover:bg-rose-100"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center">No categories found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 p-4 dark:border-slate-800">{{ $categories->links() }}</div>
    </div>
</div>
@endsection
