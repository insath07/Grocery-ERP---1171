<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Support\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('settings.edit', ['setting' => Setting::current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shop_name' => ['required', 'string', 'max:180'],
            'shop_logo' => ['nullable', 'image', 'max:2048'],
            'shop_address' => ['nullable', 'string', 'max:1000'],
            'shop_phone' => ['nullable', 'string', 'max:60'],
            'shop_email' => ['nullable', 'email', 'max:160'],
            'currency' => ['required', 'string', 'max:12'],
            'tax_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'invoice_footer_message' => ['required', 'string', 'max:240'],
            'low_stock_alert_limit' => ['required', 'integer', 'min:0'],
            'theme_color' => ['required', 'string', 'max:30'],
            'backup_enabled' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('shop_logo')) {
            $validated['shop_logo'] = $request->file('shop_logo')->store('settings', 'public');
        }

        $validated['backup_enabled'] = $request->boolean('backup_enabled');

        $setting = Setting::current();
        $setting->update($validated);
        Activity::log('update', 'Settings', 'Updated shop settings.', $setting);

        return back()->with('success', 'Settings updated successfully.');
    }

    public function backup()
    {
        $driver = DB::getDriverName();
        $tables = $driver === 'sqlite'
            ? collect(DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'"))->pluck('name')
            : collect(DB::select('SHOW TABLES'))->map(fn ($row) => array_values((array) $row)[0]);

        $payload = [
            'generated_at' => now()->toIso8601String(),
            'app' => config('app.name'),
            'tables' => [],
        ];

        foreach ($tables as $table) {
            $payload['tables'][$table] = DB::table($table)->get();
        }

        Activity::log('backup', 'Settings', 'Downloaded database backup.');

        return response()->streamDownload(function () use ($payload) {
            echo json_encode($payload, JSON_PRETTY_PRINT);
        }, 'enterprise-grocery-erp-backup-'.now()->format('Ymd-His').'.json', [
            'Content-Type' => 'application/json',
        ]);
    }
}
