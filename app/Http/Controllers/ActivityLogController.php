<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $logs = ActivityLog::with('user')
            ->when($request->search, fn ($query, $search) => $query->where('description', 'like', "%{$search}%")->orWhere('module', 'like', "%{$search}%")->orWhere('action', 'like', "%{$search}%"))
            ->when($request->module, fn ($query, $module) => $query->where('module', $module))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $modules = ActivityLog::distinct()->pluck('module')->filter()->values();

        return view('activity_logs.index', compact('logs', 'modules'));
    }
}
