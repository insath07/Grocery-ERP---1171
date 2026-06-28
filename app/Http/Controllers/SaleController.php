<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Sale;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $sales = Sale::with(['customer', 'user'])
            ->when($request->search, fn ($query, $search) => $query->where('invoice_number', 'like', "%{$search}%"))
            ->when($request->customer_id, fn ($query, $id) => $query->where('customer_id', $id))
            ->when($request->date_from, fn ($query, $date) => $query->whereDate('sale_date', '>=', $date))
            ->when($request->date_to, fn ($query, $date) => $query->whereDate('sale_date', '<=', $date))
            ->latest('sale_date')
            ->paginate(15)
            ->withQueryString();

        return view('sales.index', [
            'sales' => $sales,
            'customers' => Customer::orderBy('name')->get(),
        ]);
    }

    public function show(Sale $sale): View
    {
        $sale->load(['customer', 'user', 'items.product', 'payments']);

        return view('sales.show', compact('sale'));
    }

    public function invoice(Sale $sale): View
    {
        $sale->load(['customer', 'user', 'items.product', 'payments']);

        return view('sales.invoice', [
            'sale' => $sale,
            'setting' => Setting::current(),
        ]);
    }

    public function pdf(Sale $sale)
    {
        $sale->load(['customer', 'user', 'items.product', 'payments']);
        $setting = Setting::current();

        return Pdf::loadView('sales.invoice-pdf', compact('sale', 'setting'))
            ->setPaper('a4')
            ->download($sale->invoice_number.'.pdf');
    }
}
