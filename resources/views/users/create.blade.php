@extends('layouts.app')

@section('title', 'Add User | Enterprise Grocery ERP')
@section('page-title', 'Add User')

@section('content')
<div class="erp-card max-w-4xl">
    <form method="POST" action="{{ route('users.store') }}" class="space-y-6">
        @csrf
        @include('users.form', ['user' => null])
        <div class="flex gap-3"><button class="erp-btn">Save User</button><a href="{{ route('users.index') }}" class="erp-btn-secondary">Cancel</a></div>
    </form>
</div>
@endsection
