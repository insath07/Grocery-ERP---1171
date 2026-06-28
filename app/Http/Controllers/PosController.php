<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Setting;
use App\Support\Activity;
use App\Support\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        return view('pos.index', [
            'products' => Product::active()->where('quantity', '>', 0)->orderBy('name')->take(80)->get(),
            'customers' => Customer::where('status', 'active')->orderBy('name')->get(),
            'todaySales' => Sale::with('customer')->whereDate('sale_date', now()->toDateString())->latest('sale_date')->take(10)->get(),
            'setting' => Setting::current(),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $products = Product::with('category')
            ->active()
            ->where('quantity', '>', 0)
            ->search($request->get('q'))
            ->take(20)
            ->get()
            ->map(fn (Product $product) => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'barcode' => $product->barcode,
                'category' => $product->category?->name,
                'quantity' => $product->quantity,
                'price' => (float) $product->selling_price,
                'discount' => (float) $product->discount,
                'tax' => (float) $product->tax,
            ]);

        return response()->json($products);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'payment_method' => ['required', Rule::in(['cash', 'card', 'qr'])],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.discount' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.tax' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $sale = DB::transaction(function () use ($validated, $request) {
            $subtotal = 0;
            $discountTotal = 0;
            $taxTotal = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                if ($product->status !== 'active') {
                    throw ValidationException::withMessages(['items' => "{$product->name} is inactive."]);
                }

                if ($item['quantity'] > $product->quantity) {
                    throw ValidationException::withMessages(['items' => "{$product->name} has only {$product->quantity} units available."]);
                }

                // Prices always come from the locked product record. Never trust a
                // browser-submitted price for a financial transaction.
                $unitPrice = (float) $product->selling_price;
                $lineSubtotal = $item['quantity'] * $unitPrice;
                $lineDiscount = $lineSubtotal * ((float) ($item['discount'] ?? 0) / 100);
                $lineTax = ($lineSubtotal - $lineDiscount) * ((float) ($item['tax'] ?? 0) / 100);
                $lineTotal = $lineSubtotal - $lineDiscount + $lineTax;

                $subtotal += $lineSubtotal;
                $discountTotal += $lineDiscount;
                $taxTotal += $lineTax;

                $preparedItems[] = compact('product', 'item', 'unitPrice', 'lineDiscount', 'lineTax', 'lineTotal');
            }

            $grandTotal = $subtotal - $discountTotal + $taxTotal;
            $paidAmount = (float) $validated['paid_amount'];

            $sale = Sale::create([
                'invoice_number' => $this->nextInvoiceNumber(),
                'customer_id' => $validated['customer_id'] ?? null,
                'user_id' => $request->user()->id,
                'sale_date' => now(),
                'subtotal' => $subtotal,
                'discount_amount' => $discountTotal,
                'tax_amount' => $taxTotal,
                'grand_total' => $grandTotal,
                'payment_method' => $validated['payment_method'],
                'paid_amount' => $paidAmount,
                'balance_amount' => max($paidAmount - $grandTotal, 0),
                'payment_status' => $paidAmount >= $grandTotal ? 'paid' : ($paidAmount > 0 ? 'partial' : 'unpaid'),
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($preparedItems as $prepared) {
                $sale->items()->create([
                    'product_id' => $prepared['product']->id,
                    'quantity' => $prepared['item']['quantity'],
                    'unit_price' => $prepared['unitPrice'],
                    'discount_amount' => $prepared['lineDiscount'],
                    'tax_amount' => $prepared['lineTax'],
                    'line_total' => $prepared['lineTotal'],
                ]);

                InventoryService::decrease($prepared['product'], (int) $prepared['item']['quantity'], 'sale_created', $sale, 'POS sale stock deduction.');
            }

            $collectedAmount = min($paidAmount, $grandTotal);

            if ($collectedAmount > 0) {
                Payment::create([
                    'sale_id' => $sale->id,
                    'user_id' => $request->user()->id,
                    'type' => 'income',
                    'method' => $validated['payment_method'],
                    // Cash tendered can be higher than the bill. Change is not income.
                    'amount' => $collectedAmount,
                    'status' => 'completed',
                    'reference' => $sale->invoice_number,
                    'paid_at' => now(),
                ]);
            }

            if ($sale->customer) {
                $sale->customer->increment('loyalty_points', (int) floor($sale->grand_total / 100));
            }

            return $sale;
        });

        Activity::log('create', 'Sales', "Created sale {$sale->invoice_number}.", $sale);

        return redirect()->route('sales.invoice', ['sale' => $sale, 'print' => 1])
            ->with('success', 'Sale completed. Your 80mm receipt is ready to print.');
    }

    public function today(): View
    {
        $sales = Sale::with(['customer', 'user'])->whereDate('sale_date', now()->toDateString())->latest('sale_date')->paginate(15);

        return view('pos.today', compact('sales'));
    }

    private function nextInvoiceNumber(): string
    {
        $count = Sale::whereDate('created_at', now()->toDateString())->count() + 1;

        return 'INV-'.now()->format('Ymd').'-'.str_pad((string) $count, 4, '0', STR_PAD_LEFT);
    }
}
