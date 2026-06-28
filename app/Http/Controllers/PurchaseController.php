<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Support\Activity;
use App\Support\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function index(Request $request): View
    {
        $purchases = Purchase::with(['supplier', 'user'])
            ->when($request->search, fn ($query, $search) => $query->where('purchase_number', 'like', "%{$search}%")->orWhere('supplier_invoice_number', 'like', "%{$search}%"))
            ->when($request->supplier_id, fn ($query, $id) => $query->where('supplier_id', $id))
            ->when($request->payment_status, fn ($query, $status) => $query->where('payment_status', $status))
            ->when($request->date_from, fn ($query, $date) => $query->whereDate('purchase_date', '>=', $date))
            ->when($request->date_to, fn ($query, $date) => $query->whereDate('purchase_date', '<=', $date))
            ->latest('purchase_date')
            ->paginate(12)
            ->withQueryString();

        return view('purchases.index', [
            'purchases' => $purchases,
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('purchases.create', [
            'suppliers' => Supplier::where('status', 'active')->orderBy('name')->get(),
            'products' => Product::active()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'supplier_invoice_number' => ['nullable', 'string', 'max:120'],
            'purchase_date' => ['required', 'date'],
            'payment_status' => ['required', Rule::in(['paid', 'partial', 'unpaid'])],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'receive_stock' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.purchase_price' => ['required', 'numeric', 'min:0'],
        ]);

        $purchase = DB::transaction(function () use ($validated, $request) {
            $subtotal = collect($validated['items'])->sum(fn ($item) => $item['quantity'] * $item['purchase_price']);
            $paidAmount = (float) ($validated['paid_amount'] ?? 0);

            $purchase = Purchase::create([
                'purchase_number' => $this->nextPurchaseNumber(),
                'supplier_id' => $validated['supplier_id'],
                'user_id' => $request->user()->id,
                'supplier_invoice_number' => $validated['supplier_invoice_number'] ?? null,
                'purchase_date' => $validated['purchase_date'],
                'subtotal' => $subtotal,
                'tax_amount' => 0,
                'discount_amount' => 0,
                'total_cost' => $subtotal,
                'payment_status' => $validated['payment_status'],
                'status' => $request->boolean('receive_stock', true) ? 'received' : 'ordered',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                $lineTotal = $item['quantity'] * $item['purchase_price'];

                $purchase->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'purchase_price' => $item['purchase_price'],
                    'line_total' => $lineTotal,
                ]);

                $product->forceFill(['purchase_price' => $item['purchase_price']])->save();

                if ($purchase->status === 'received') {
                    InventoryService::increase($product, (int) $item['quantity'], 'purchase_received', $purchase, 'Stock received from supplier purchase.');
                }
            }

            if ($paidAmount > 0) {
                Payment::create([
                    'purchase_id' => $purchase->id,
                    'user_id' => $request->user()->id,
                    'type' => 'expense',
                    'method' => 'cash',
                    'amount' => $paidAmount,
                    'status' => 'completed',
                    'reference' => $purchase->purchase_number,
                    'paid_at' => now(),
                ]);
            }

            if ($purchase->payment_status !== 'paid') {
                $purchase->supplier->increment('outstanding_balance', max($purchase->total_cost - $paidAmount, 0));
            }

            return $purchase;
        });

        Activity::log('create', 'Purchases', "Created purchase {$purchase->purchase_number}.", $purchase);

        return redirect()->route('purchases.show', $purchase)->with('success', 'Purchase saved and stock updated successfully.');
    }

    public function show(Purchase $purchase): View
    {
        $purchase->load(['supplier', 'user', 'items.product', 'payments']);

        return view('purchases.show', compact('purchase'));
    }

    private function nextPurchaseNumber(): string
    {
        $count = Purchase::whereDate('created_at', now()->toDateString())->count() + 1;

        return 'PO-'.now()->format('Ymd').'-'.str_pad((string) $count, 4, '0', STR_PAD_LEFT);
    }
}
