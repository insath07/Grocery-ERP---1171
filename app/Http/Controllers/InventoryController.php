<?php

namespace App\Http\Controllers;

use App\Models\InventoryLog;
use App\Models\Product;
use App\Support\Activity;
use App\Support\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with(['category', 'supplier'])
            ->search($request->search)
            ->when($request->stock_status === 'low', fn ($query) => $query->whereColumn('quantity', '<=', 'minimum_stock_level')->where('quantity', '>', 0))
            ->when($request->stock_status === 'out', fn ($query) => $query->where('quantity', 0))
            ->when($request->stock_status === 'expiring', fn ($query) => $query->whereDate('expiry_date', '<=', now()->addDays(30))->whereDate('expiry_date', '>=', now()))
            ->orderBy('quantity')
            ->paginate(15)
            ->withQueryString();

        $logs = InventoryLog::with(['product', 'user'])->latest()->take(25)->get();
        $adjustProducts = Product::orderBy('name')->get();

        return view('inventory.index', compact('products', 'logs', 'adjustProducts'));
    }

    public function adjust(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'adjustment_type' => ['required', Rule::in(['increase', 'decrease', 'set'])],
            'quantity' => ['required', 'integer', 'min:0'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

            match ($validated['adjustment_type']) {
                'increase' => InventoryService::increase($product, (int) $validated['quantity'], 'stock_adjustment', null, $validated['note'] ?? 'Manual stock increase'),
                'decrease' => InventoryService::decrease($product, (int) $validated['quantity'], 'stock_adjustment', null, $validated['note'] ?? 'Manual stock decrease'),
                'set' => InventoryService::set($product, (int) $validated['quantity'], 'stock_adjustment', $validated['note'] ?? 'Manual stock set'),
            };

            Activity::log('update', 'Inventory', "Adjusted stock for {$product->name}.", $product);
        });

        return back()->with('success', 'Stock adjusted successfully.');
    }
}
