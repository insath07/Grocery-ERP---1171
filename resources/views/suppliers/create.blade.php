@extends('layouts.app')

@section('title', 'Add Supplier | Enterprise Grocery ERP')
@section('page-title', 'Add Supplier')

@section('content')
<div class="erp-card max-w-5xl">
    <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-6">
        @csrf
        @include('suppliers.form', ['supplier' => null])
        <div class="flex gap-3">
            <button class="erp-btn">Save Supplier</button>
            <a href="{{ route('suppliers.index') }}" class="erp-btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
