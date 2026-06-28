@extends('layouts.app')

@section('title', 'Edit Customer | Enterprise Grocery ERP')
@section('page-title', 'Edit Customer')

@section('content')
<div class="erp-card max-w-4xl">
    <form method="POST" action="{{ route('customers.update', $customer) }}" class="space-y-6">
        @csrf
        @method('PUT')
        @include('customers.form', ['customer' => $customer])
        <div class="flex gap-3">
            <button class="erp-btn">Update Customer</button>
            <a href="{{ route('customers.show', $customer) }}" class="erp-btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
