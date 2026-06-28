@extends('layouts.app')

@section('title', 'Edit Category | Enterprise Grocery ERP')
@section('page-title', 'Edit Category')

@section('content')
<div class="erp-card max-w-3xl">
    <form method="POST" action="{{ route('categories.update', $category) }}" enctype="multipart/form-data" class="grid gap-5">
        @csrf
        @method('PUT')
        @include('categories.form', ['category' => $category])
        <div class="flex gap-3">
            <button class="erp-btn">Update Category</button>
            <a href="{{ route('categories.index') }}" class="erp-btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
