@extends('layouts.app')

@section('title', 'Edit Product | Enterprise Grocery ERP')
@section('page-title', 'Edit Product')

@section('content')
<div class="erp-card">
    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        @include('products.form', ['product' => $product])
        <div class="flex gap-3">
            <button class="erp-btn">Update Product</button>
            <a href="{{ route('products.show', $product) }}" class="erp-btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
