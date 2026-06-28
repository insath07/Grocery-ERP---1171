@extends('layouts.app')

@section('title', 'Edit Supplier | Enterprise Grocery ERP')
@section('page-title', 'Edit Supplier')

@section('content')
<div class="erp-card max-w-5xl">
    <form method="POST" action="{{ route('suppliers.update', $supplier) }}" class="space-y-6">
        @csrf
        @method('PUT')
        @include('suppliers.form', ['supplier' => $supplier])
        <div class="flex gap-3">
            <button class="erp-btn">Update Supplier</button>
            <a href="{{ route('suppliers.show', $supplier) }}" class="erp-btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
