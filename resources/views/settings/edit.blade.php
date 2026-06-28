@extends('layouts.app')

@section('title', 'Settings | Enterprise Grocery ERP')
@section('page-title', 'Shop Settings')

@section('content')
<div class="grid gap-6 xl:grid-cols-[1.2fr_.8fr]">
    <div class="erp-card">
        <h2 class="text-2xl font-black">Business Profile</h2>
        <p class="text-sm text-slate-500">Used across the navbar, invoices, PDF downloads, tax defaults, and low-stock alerts.</p>
        <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
            @csrf
            @method('PATCH')
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="erp-label">Shop Name</label>
                    <input class="erp-input" name="shop_name" value="{{ old('shop_name', $setting->shop_name) }}" required>
                </div>
                <div>
                    <label class="erp-label">Shop Email</label>
                    <input class="erp-input" type="email" name="shop_email" value="{{ old('shop_email', $setting->shop_email) }}">
                </div>
                <div>
                    <label class="erp-label">Phone</label>
                    <input class="erp-input" name="shop_phone" value="{{ old('shop_phone', $setting->shop_phone) }}">
                </div>
                <div>
                    <label class="erp-label">Currency</label>
                    <input class="erp-input" name="currency" value="{{ old('currency', $setting->currency) }}" required>
                </div>
                <div>
                    <label class="erp-label">Tax Percentage</label>
                    <input class="erp-input" type="number" step="0.01" min="0" max="100" name="tax_percentage" value="{{ old('tax_percentage', $setting->tax_percentage) }}" required>
                </div>
                <div>
                    <label class="erp-label">Low Stock Alert Limit</label>
                    <input class="erp-input" type="number" min="0" name="low_stock_alert_limit" value="{{ old('low_stock_alert_limit', $setting->low_stock_alert_limit) }}" required>
                </div>
                <div>
                    <label class="erp-label">Theme Color</label>
                    <input class="erp-input" name="theme_color" value="{{ old('theme_color', $setting->theme_color) }}" required>
                </div>
                <div>
                    <label class="erp-label">Logo</label>
                    <input class="erp-input" type="file" name="shop_logo" accept="image/*">
                </div>
                <div class="md:col-span-2">
                    <label class="erp-label">Address</label>
                    <textarea class="erp-input min-h-24" name="shop_address">{{ old('shop_address', $setting->shop_address) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="erp-label">Invoice Footer Message</label>
                    <input class="erp-input" name="invoice_footer_message" value="{{ old('invoice_footer_message', $setting->invoice_footer_message) }}" required>
                </div>
                <div class="md:col-span-2">
                    <label class="inline-flex items-center gap-3 rounded-2xl bg-slate-50 px-4 py-3 font-bold dark:bg-slate-950">
                        <input type="checkbox" name="backup_enabled" value="1" @checked(old('backup_enabled', $setting->backup_enabled)) class="rounded border-slate-300 text-blue-600">
                        Enable backup downloads
                    </label>
                </div>
            </div>
            <button class="erp-btn">Save Settings</button>
        </form>
    </div>
    <div class="space-y-6">
        <div class="erp-card">
            <h2 class="text-xl font-black">Current Brand</h2>
            <div class="mt-5 rounded-3xl bg-slate-50 p-5 text-center dark:bg-slate-950">
                @if($setting->shop_logo)
                    <img src="{{ Storage::url($setting->shop_logo) }}" class="mx-auto h-24 w-24 rounded-3xl object-cover" alt="">
                @else
                    <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-3xl bg-blue-600 text-2xl font-black text-white">ERP</div>
                @endif
                <div class="mt-4 text-2xl font-black">{{ $setting->shop_name }}</div>
                <div class="text-sm text-slate-500">{{ $setting->shop_address }}</div>
            </div>
        </div>
        <div class="erp-card">
            <h2 class="text-xl font-black">Backup</h2>
            <p class="mt-2 text-sm text-slate-500">Download a JSON backup of database tables for local safekeeping.</p>
            <a href="{{ route('settings.backup') }}" class="erp-btn mt-5 w-full">Download Backup</a>
        </div>
    </div>
</div>
@endsection
