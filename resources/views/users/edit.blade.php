@extends('layouts.app')

@section('title', 'Edit User | Enterprise Grocery ERP')
@section('page-title', 'Edit User')

@section('content')
<div class="erp-card max-w-4xl">
    <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-6">
        @csrf
        @method('PUT')
        @include('users.form', ['user' => $user])
        <div class="flex gap-3"><button class="erp-btn">Update User</button><a href="{{ route('users.index') }}" class="erp-btn-secondary">Cancel</a></div>
    </form>
</div>
@endsection
