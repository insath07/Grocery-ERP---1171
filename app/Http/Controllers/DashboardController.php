<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use Carbon\CarbonPeriod;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();

        $dailySales = Sale::whereDate('sale_date', $today)->sum('grand_total');
        $monthlySales = Sale::whereBetween('sale_date', [$monthStart, $monthEnd])->sum('grand_total');
        $totalRevenue = Sale::sum('grand_total');
        $todayPurchases = Purchase::whereDate('purchase_date', $today)->sum('total_cost');

        $lowStockProducts = Product::with('category')->whereColumn('quantity', '<=', 'minimum_stock_level')->where('quantity', '>', 0)->latest()->take(8)->get();
        $outOfStockCount = Product::where('quantity', 0)->count();

        $profit = SaleItem::query()
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->selectRaw('COALESCE(SUM(sale_items.line_total - (products.purchase_price * sale_items.quantity)), 0) as profit')
            ->value('profit');

        $recentSales = Sale::with(['customer', 'user'])->latest('sale_date')->take(6)->get();
        $recentPurchases = Purchase::with(['supplier', 'user'])->latest('purchase_date')->take(6)->get();
        $recentLogs = ActivityLog::with('user')->latest()->take(6)->get();

        $period = collect(CarbonPeriod::create(now()->subDays(6), now()))->map(fn ($date) => $date->toDateString());

        $salesByDay = $period->map(fn ($date) => [
            'date' => $date,
            'total' => (float) Sale::whereDate('sale_date', $date)->sum('grand_total'),
        ]);

        $purchasesByDay = $period->map(fn ($date) => [
            'date' => $date,
            'total' => (float) Purchase::whereDate('purchase_date', $date)->sum('total_cost'),
        ]);

        $topProducts = SaleItem::query()
            ->selectRaw('products.name, SUM(sale_items.quantity) as sold')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->groupBy('products.name')
            ->orderByDesc('sold')
            ->take(5)
            ->get();

        $inventoryChart = [
            'In Stock' => Product::where('quantity', '>', 0)->count(),
            'Low Stock' => Product::whereColumn('quantity', '<=', 'minimum_stock_level')->where('quantity', '>', 0)->count(),
            'Out of Stock' => $outOfStockCount,
        ];

        $stats = [
            'today_sales' => $dailySales,
            'monthly_sales' => $monthlySales,
            'total_revenue' => $totalRevenue,
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_suppliers' => Supplier::count(),
            'total_customers' => Customer::count(),
            'low_stock_count' => $lowStockProducts->count(),
            'out_stock_count' => $outOfStockCount,
            'today_purchases' => $todayPurchases,
            'profit' => $profit,
        ];

        return view('dashboard', compact(
            'stats',
            'lowStockProducts',
            'recentSales',
            'recentPurchases',
            'recentLogs',
            'salesByDay',
            'purchasesByDay',
            'topProducts',
            'inventoryChart'
        ));
    }
}
