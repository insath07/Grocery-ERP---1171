<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Support\Activity;
use App\Support\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with(['category', 'supplier'])
            ->search($request->search)
            ->when($request->category_id, fn ($query, $id) => $query->where('category_id', $id))
            ->when($request->supplier_id, fn ($query, $id) => $query->where('supplier_id', $id))
            ->when($request->stock_status === 'low', fn ($query) => $query->whereColumn('quantity', '<=', 'minimum_stock_level')->where('quantity', '>', 0))
            ->when($request->stock_status === 'out', fn ($query) => $query->where('quantity', 0))
            ->when($request->min_price, fn ($query, $price) => $query->where('selling_price', '>=', $price))
            ->when($request->max_price, fn ($query, $price) => $query->where('selling_price', '<=', $price))
            ->when($request->expiry_from, fn ($query, $date) => $query->whereDate('expiry_date', '>=', $date))
            ->when($request->expiry_to, fn ($query, $date) => $query->whereDate('expiry_date', '<=', $date))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('products.index', compact('products', 'categories', 'suppliers'));
    }

    public function create(): View
    {
        return view('products.create', [
            'categories' => Category::where('status', 'active')->orderBy('name')->get(),
            'suppliers' => Supplier::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedProduct($request);
        $initialQuantity = (int) $validated['quantity'];

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        DB::transaction(function () use ($validated, $initialQuantity, &$product) {
            $validated['quantity'] = 0;
            $product = Product::create($validated);

            if ($initialQuantity > 0) {
                InventoryService::increase($product, $initialQuantity, 'opening_stock', $product, 'Initial stock balance');
            }
        });

        Activity::log('create', 'Products', "Created product {$product->name}.", $product);

        return redirect()->route('products.show', $product)->with('success', 'Product created successfully.');
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'supplier', 'inventoryLogs.user']);

        return view('products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        return view('products.edit', [
            'product' => $product,
            'categories' => Category::where('status', 'active')->orderBy('name')->get(),
            'suppliers' => Supplier::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validatedProduct($request, $product);
        $newQuantity = (int) $validated['quantity'];
        unset($validated['quantity']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        DB::transaction(function () use ($product, $validated, $newQuantity) {
            $product->update($validated);
            $product->refresh();

            if ($newQuantity !== (int) $product->quantity) {
                InventoryService::set($product, $newQuantity, 'product_update', 'Manual stock correction from product edit');
            }
        });

        Activity::log('update', 'Products', "Updated product {$product->name}.", $product);

        return redirect()->route('products.show', $product)->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        Activity::log('delete', 'Products', "Deleted product {$product->name}.", $product);

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    public function search(Request $request): JsonResponse
    {
        $products = Product::with(['category', 'supplier'])
            ->active()
            ->search($request->get('q'))
            ->when($request->category_id, fn ($query, $id) => $query->where('category_id', $id))
            ->when($request->supplier_id, fn ($query, $id) => $query->where('supplier_id', $id))
            ->take(20)
            ->get()
            ->map(fn (Product $product) => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'barcode' => $product->barcode,
                'category' => $product->category?->name,
                'supplier' => $product->supplier?->name,
                'quantity' => $product->quantity,
                'price' => (float) $product->selling_price,
                'discount' => (float) $product->discount,
                'tax' => (float) $product->tax,
            ]);

        return response()->json($products);
    }

    private function validatedProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'sku' => ['required', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($product)],
            'barcode' => ['nullable', 'string', 'max:100', Rule::unique('products', 'barcode')->ignore($product)],
            'category_id' => ['nullable', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'image' => ['nullable', 'image', 'max:2048'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'minimum_stock_level' => ['required', 'integer', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'tax' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'expiry_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
