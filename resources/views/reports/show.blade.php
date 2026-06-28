@extends('layouts.app')

@section('title', $title.' | Reports')
@section('page-title', $title)

@section('content')
<div class="space-y-6">
    <div class="erp-card">
        <form class="grid gap-3 lg:grid-cols-[1fr_180px_180px_auto_auto_auto_auto]" method="GET">
            <input class="erp-input" name="search" value="{{ request('search') }}" placeholder="Search report...">
            <input class="erp-input" type="date" name="date_from" value="{{ request('date_from') }}">
            <input class="erp-input" type="date" name="date_to" value="{{ request('date_to') }}">
            <button class="erp-btn-secondary">Filter</button>
            <button type="button" onclick="window.print()" class="erp-btn-secondary">Print</button>
            <a class="erp-btn-secondary" href="{{ route('reports.export', [$type, 'pdf'] + request()->query()) }}">PDF</a>
            <a class="erp-btn-secondary" href="{{ route('reports.export', [$type, 'excel'] + request()->query()) }}">Excel</a>
        </form>
        <div class="mt-3">
            <a class="text-sm font-black text-blue-600" href="{{ route('reports.export', [$type, 'csv'] + request()->query()) }}">Download CSV</a>
        </div>
    </div>

    <div class="erp-card overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="erp-table">
                <thead><tr>@foreach($headers as $header)<th>{{ $header }}</th>@endforeach</tr></thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($rows as $row)
                        <tr>@foreach($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
                    @empty
                        <tr><td colspan="{{ count($headers) }}" class="text-center">No report data found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
