@extends('layouts.app')

@section('title', 'Add Customer | Enterprise Grocery ERP')
@section('page-title', 'Add Customer')

@section('content')
<div class="erp-card max-w-4xl">
    <form method="POST" action="{{ route('customers.store') }}" class="space-y-6">
        @csrf
        @include('customers.form', ['customer' => null])
        <div class="flex gap-3">
            <button class="erp-btn">Save Customer</button>
            <a href="{{ route('customers.index') }}" class="erp-btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
