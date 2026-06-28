<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Payment;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Support\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function index(): View
    {
        $salesIncome = Sale::sum('grand_total');
        $purchaseExpenses = Purchase::sum('total_cost');
        $otherExpenses = Expense::sum('amount');
        $profit = SaleItem::query()
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->selectRaw('COALESCE(SUM(sale_items.line_total - (products.purchase_price * sale_items.quantity)), 0) as profit')
            ->value('profit') - $otherExpenses;

        $payments = Payment::latest('paid_at')->take(12)->get();
        $expenses = Expense::latest('expense_date')->paginate(10);

        $dailyClosing = [
            'sales' => Sale::whereDate('sale_date', now())->sum('grand_total'),
            'purchases' => Purchase::whereDate('purchase_date', now())->sum('total_cost'),
            'expenses' => Expense::whereDate('expense_date', now())->sum('amount'),
        ];

        return view('finance.index', compact('salesIncome', 'purchaseExpenses', 'otherExpenses', 'profit', 'payments', 'expenses', 'dailyClosing'));
    }

    public function storeExpense(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'expense_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $expense = Expense::create($validated + ['user_id' => $request->user()->id]);
        Activity::log('create', 'Finance', "Recorded expense {$expense->title}.", $expense);

        return back()->with('success', 'Expense recorded successfully.');
    }
}
