@extends('layouts.app')

@section('title', 'Add Product | Enterprise Grocery ERP')
@section('page-title', 'Add Product')

@section('content')
<div class="erp-card">
    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @include('products.form', ['product' => null])
        <div class="flex gap-3">
            <button class="erp-btn">Save Product</button>
            <a href="{{ route('products.index') }}" class="erp-btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
