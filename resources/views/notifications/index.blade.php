@extends('layouts.app')

@section('title', 'Notifications | Enterprise Grocery ERP')
@section('page-title', 'Notifications')

@section('content')
<div class="erp-card overflow-hidden p-0">
    <div class="p-5">
        <form method="GET" class="grid gap-3 md:grid-cols-[180px_180px_auto]">
            <select class="erp-input" name="type">
                <option value="">All types</option>
                @foreach(['low_stock','out_of_stock','purchase_received','expiry_alert','new_sale'] as $type)
                    <option value="{{ $type }}" @selected(request('type') === $type)>{{ Str::headline($type) }}</option>
                @endforeach
            </select>
            <select class="erp-input" name="status">
                <option value="">All statuses</option>
                <option value="unread" @selected(request('status') === 'unread')>Unread</option>
            </select>
            <button class="erp-btn-secondary">Filter</button>
        </form>
    </div>
    <div class="divide-y divide-slate-100 dark:divide-slate-800">
        @forelse($notifications as $notification)
            <div class="flex flex-col gap-3 p-5 md:flex-row md:items-center md:justify-between {{ $notification->read_at ? '' : 'bg-blue-50/60 dark:bg-blue-950/20' }}">
                <div>
                    <div class="text-xs font-black uppercase tracking-[0.16em] text-blue-600">{{ Str::headline($notification->type) }}</div>
                    <div class="mt-1 font-black">{{ $notification->title }}</div>
                    <div class="text-sm text-slate-500">{{ $notification->message }}</div>
                    <div class="mt-1 text-xs text-slate-400">{{ $notification->created_at->diffForHumans() }}</div>
                </div>
                @unless($notification->read_at)
                    <form method="POST" action="{{ route('notifications.read', $notification) }}">
                        @csrf
                        @method('PATCH')
                        <button class="erp-btn-secondary px-4 py-2">Mark read</button>
                    </form>
                @endunless
            </div>
        @empty
            <div class="p-8 text-center text-slate-500">No notifications found.</div>
        @endforelse
    </div>
    <div class="border-t border-slate-200 p-4 dark:border-slate-800">{{ $notifications->links() }}</div>
</div>
@endsection
