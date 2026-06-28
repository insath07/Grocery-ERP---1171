<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\InventoryLog;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private array $types = [
        'daily-sales' => 'Daily Sales Report',
        'monthly-sales' => 'Monthly Sales Report',
        'stock' => 'Stock Report',
        'low-stock' => 'Low Stock Alert Report',
        'purchases' => 'Purchase Report',
        'suppliers' => 'Supplier Report',
        'products' => 'Product Report',
        'profit' => 'Profit Report',
        'customers' => 'Customer Report',
        'inventory-movement' => 'Inventory Movement Report',
    ];

    public function index(): View
    {
        return view('reports.index', ['types' => $this->types]);
    }

    public function show(Request $request, string $type): View
    {
        [$title, $headers, $rows] = $this->build($request, $type);

        return view('reports.show', compact('type', 'title', 'headers', 'rows'));
    }

    public function export(Request $request, string $type, string $format)
    {
        [$title, $headers, $rows] = $this->build($request, $type);

        abort_unless(in_array($format, ['pdf', 'csv', 'excel'], true), 404);

        if ($format === 'pdf') {
            return Pdf::loadView('reports.export-pdf', compact('title', 'headers', 'rows'))->download(str($title)->slug().'.pdf');
        }

        if ($format === 'excel') {
            return response()
                ->view('reports.export-excel', compact('title', 'headers', 'rows'))
                ->header('Content-Type', 'application/vnd.ms-excel')
                ->header('Content-Disposition', 'attachment; filename="'.str($title)->slug().'.xls"');
        }

        return new StreamedResponse(function () use ($headers, $rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headers);
            foreach ($rows as $row) {
                fputcsv($handle, array_values($row));
            }
            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.str($title)->slug().'.csv"',
        ]);
    }

    private function build(Request $request, string $type): array
    {
        abort_unless(array_key_exists($type, $this->types), 404);

        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $search = $request->get('search');

        return match ($type) {
            'daily-sales', 'monthly-sales' => $this->salesReport($type, $dateFrom, $dateTo, $search),
            'stock' => $this->stockReport($search),
            'low-stock' => $this->lowStockReport($search),
            'purchases' => $this->purchaseReport($dateFrom, $dateTo, $search),
            'suppliers' => $this->supplierReport($search),
            'products' => $this->productReport($search),
            'profit' => $this->profitReport($dateFrom, $dateTo),
            'customers' => $this->customerReport($search),
            'inventory-movement' => $this->inventoryMovementReport($dateFrom, $dateTo, $search),
        };
    }

    private function salesReport(string $type, ?string $dateFrom, ?string $dateTo, ?string $search): array
    {
        $sales = Sale::with('customer')
            ->when($type === 'daily-sales' && ! $dateFrom && ! $dateTo, fn ($query) => $query->whereDate('sale_date', now()))
            ->when($type === 'monthly-sales' && ! $dateFrom && ! $dateTo, fn ($query) => $query->whereMonth('sale_date', now()->month)->whereYear('sale_date', now()->year))
            ->when($dateFrom, fn ($query) => $query->whereDate('sale_date', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('sale_date', '<=', $dateTo))
            ->when($search, fn ($query) => $query->where('invoice_number', 'like', "%{$search}%"))
            ->latest('sale_date')
            ->get();

        return [$this->types[$type], ['Invoice', 'Customer', 'Date', 'Subtotal', 'Discount', 'Tax', 'Grand Total'], $sales->map(fn ($sale) => [
            $sale->invoice_number,
            $sale->customer?->name ?? 'Walk-in',
            $sale->sale_date->format('Y-m-d H:i'),
            number_format((float) $sale->subtotal, 2),
            number_format((float) $sale->discount_amount, 2),
            number_format((float) $sale->tax_amount, 2),
            number_format((float) $sale->grand_total, 2),
        ])];
    }

    private function stockReport(?string $search): array
    {
        $products = Product::with('category')->search($search)->orderBy('name')->get();

        return [$this->types['stock'], ['SKU', 'Product', 'Category', 'Stock', 'Minimum', 'Status'], $products->map(fn ($product) => [
            $product->sku,
            $product->name,
            $product->category?->name ?? '-',
            $product->quantity,
            $product->minimum_stock_level,
            $product->quantity === 0 ? 'Out of Stock' : ($product->quantity <= $product->minimum_stock_level ? 'Low Stock' : 'In Stock'),
        ])];
    }

    private function lowStockReport(?string $search): array
    {
        $products = Product::with('category')->search($search)->whereColumn('quantity', '<=', 'minimum_stock_level')->orderBy('quantity')->get();

        return [$this->types['low-stock'], ['SKU', 'Product', 'Category', 'Stock', 'Minimum'], $products->map(fn ($product) => [
            $product->sku,
            $product->name,
            $product->category?->name ?? '-',
            $product->quantity,
            $product->minimum_stock_level,
        ])];
    }

    private function purchaseReport(?string $dateFrom, ?string $dateTo, ?string $search): array
    {
        $purchases = Purchase::with('supplier')
            ->when($dateFrom, fn ($query) => $query->whereDate('purchase_date', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('purchase_date', '<=', $dateTo))
            ->when($search, fn ($query) => $query->where('purchase_number', 'like', "%{$search}%"))
            ->latest('purchase_date')
            ->get();

        return [$this->types['purchases'], ['Purchase No', 'Supplier', 'Date', 'Status', 'Payment', 'Total'], $purchases->map(fn ($purchase) => [
            $purchase->purchase_number,
            $purchase->supplier?->name,
            $purchase->purchase_date->format('Y-m-d'),
            ucfirst($purchase->status),
            ucfirst($purchase->payment_status),
            number_format((float) $purchase->total_cost, 2),
        ])];
    }

    private function supplierReport(?string $search): array
    {
        $suppliers = Supplier::withCount('purchases')
            ->when($search, fn ($query) => $query->where('name', 'like', "%{$search}%")->orWhere('company_name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->get();

        return [$this->types['suppliers'], ['Supplier', 'Company', 'Phone', 'Email', 'Purchases', 'Outstanding'], $suppliers->map(fn ($supplier) => [
            $supplier->name,
            $supplier->company_name,
            $supplier->phone,
            $supplier->email,
            $supplier->purchases_count,
            number_format((float) $supplier->outstanding_balance, 2),
        ])];
    }

    private function productReport(?string $search): array
    {
        $products = Product::with(['category', 'supplier'])->withSum('saleItems as sold_units', 'quantity')->search($search)->orderBy('name')->get();

        return [$this->types['products'], ['SKU', 'Product', 'Category', 'Supplier', 'Cost', 'Price', 'Stock', 'Sold'], $products->map(fn ($product) => [
            $product->sku,
            $product->name,
            $product->category?->name,
            $product->supplier?->name,
            number_format((float) $product->purchase_price, 2),
            number_format((float) $product->selling_price, 2),
            $product->quantity,
            $product->sold_units ?? 0,
        ])];
    }

    private function profitReport(?string $dateFrom, ?string $dateTo): array
    {
        $items = SaleItem::query()
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->when($dateFrom, fn ($query) => $query->whereDate('sales.sale_date', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('sales.sale_date', '<=', $dateTo))
            ->selectRaw('products.name, SUM(sale_items.quantity) as sold, SUM(sale_items.line_total) as revenue, SUM(products.purchase_price * sale_items.quantity) as cost')
            ->groupBy('products.name')
            ->orderByDesc('revenue')
            ->get();

        return [$this->types['profit'], ['Product', 'Sold Units', 'Revenue', 'Cost', 'Profit'], $items->map(fn ($row) => [
            $row->name,
            $row->sold,
            number_format((float) $row->revenue, 2),
            number_format((float) $row->cost, 2),
            number_format((float) ($row->revenue - $row->cost), 2),
        ])];
    }

    private function customerReport(?string $search): array
    {
        $customers = Customer::withCount('sales')->withSum('sales as total_spent', 'grand_total')
            ->when($search, fn ($query) => $query->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"))
            ->orderBy('name')
            ->get();

        return [$this->types['customers'], ['Customer', 'Phone', 'Email', 'Sales', 'Total Spent', 'Loyalty Points'], $customers->map(fn ($customer) => [
            $customer->name,
            $customer->phone,
            $customer->email,
            $customer->sales_count,
            number_format((float) ($customer->total_spent ?? 0), 2),
            $customer->loyalty_points,
        ])];
    }

    private function inventoryMovementReport(?string $dateFrom, ?string $dateTo, ?string $search): array
    {
        $logs = InventoryLog::with(['product', 'user'])
            ->when($dateFrom, fn ($query) => $query->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($query) => $query->whereDate('created_at', '<=', $dateTo))
            ->when($search, fn ($query) => $query->whereHas('product', fn ($query) => $query->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%")))
            ->latest()
            ->get();

        return [$this->types['inventory-movement'], ['Date', 'Product', 'Type', 'Before', 'Change', 'After', 'User'], $logs->map(fn ($log) => [
            $log->created_at->format('Y-m-d H:i'),
            $log->product?->name,
            str($log->type)->headline(),
            $log->quantity_before,
            $log->quantity_change,
            $log->quantity_after,
            $log->user?->name ?? 'System',
        ])];
    }
}
