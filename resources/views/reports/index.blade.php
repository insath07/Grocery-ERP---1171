@extends('layouts.app')

@section('title', 'Reports | Enterprise Grocery ERP')
@section('page-title', 'Reports')

@section('content')
<div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
    @foreach($types as $type => $title)
        <a href="{{ route('reports.show', $type) }}" class="erp-card transition hover:-translate-y-1 hover:shadow-blue-200/70 dark:hover:shadow-black/40">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-950">
                <i class="fa-solid fa-file-lines"></i>
            </div>
            <h2 class="mt-4 text-xl font-black">{{ $title }}</h2>
            <p class="mt-2 text-sm text-slate-500">Filter, print, export PDF, Excel, or CSV.</p>
        </a>
    @endforeach
</div>
@endsection
