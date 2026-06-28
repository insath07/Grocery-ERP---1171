@extends('layouts.app')

@section('title', 'Activity Logs | Enterprise Grocery ERP')
@section('page-title', 'Activity Logs')

@section('content')
<div class="space-y-6">
    <div class="erp-card">
        <form method="GET" class="grid gap-3 md:grid-cols-[1fr_220px_auto]">
            <input class="erp-input" name="search" value="{{ request('search') }}" placeholder="Search action, module, description...">
            <select class="erp-input" name="module">
                <option value="">All modules</option>
                @foreach($modules as $module)
                    <option value="{{ $module }}" @selected(request('module') === $module)>{{ $module }}</option>
                @endforeach
            </select>
            <button class="erp-btn-secondary">Filter</button>
        </form>
    </div>
    <div class="erp-card overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="erp-table">
                <thead><tr><th>Date</th><th>User</th><th>Module</th><th>Action</th><th>Description</th><th>IP</th></tr></thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ $log->user?->name ?? 'System' }}</td>
                            <td>{{ $log->module }}</td>
                            <td>{{ Str::headline($log->action) }}</td>
                            <td>{{ $log->description }}</td>
                            <td>{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">No logs found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 p-4 dark:border-slate-800">{{ $logs->links() }}</div>
    </div>
</div>
@endsection
