@extends('layouts.app')

@section('title', 'Add Category | Enterprise Grocery ERP')
@section('page-title', 'Add Category')

@section('content')
<div class="erp-card max-w-3xl">
    <form method="POST" action="{{ route('categories.store') }}" enctype="multipart/form-data" class="grid gap-5">
        @csrf
        @include('categories.form', ['category' => null])
        <div class="flex gap-3">
            <button class="erp-btn">Save Category</button>
            <a href="{{ route('categories.index') }}" class="erp-btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
