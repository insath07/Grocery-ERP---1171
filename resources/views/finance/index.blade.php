@extends('layouts.app')

@section('title', 'Finance | Enterprise Grocery ERP')
@section('page-title', 'Finance Module')

@section('content')
<div class="space-y-6">
    <div class="grid gap-4 md:grid-cols-4">
        @foreach([
            ['Sales Income', $salesIncome, 'fa-arrow-trend-up', 'text-emerald-600'],
            ['Purchase Expenses', $purchaseExpenses, 'fa-cart-flatbed', 'text-amber-600'],
            ['Other Expenses', $otherExpenses, 'fa-money-bill-wave', 'text-rose-600'],
            ['Estimated Profit', $profit, 'fa-chart-pie', 'text-blue-600'],
        ] as $card)
            <div class="erp-card">
                <i class="fa-solid {{ $card[2] }} {{ $card[3] }} text-2xl"></i>
                <div class="mt-3 text-sm font-bold text-slate-500">{{ $card[0] }}</div>
                <div class="text-2xl font-black">Rs.{{ number_format($card[1], 2) }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid gap-6 xl:grid-cols-[.85fr_1.15fr]">
        <div class="erp-card">
            <h2 class="text-xl font-black">Record Other Expense</h2>
            <form method="POST" action="{{ route('finance.expenses.store') }}" class="mt-5 space-y-4">
                @csrf
                <input class="erp-input" name="title" placeholder="Expense title" required>
                <div class="grid gap-3 md:grid-cols-2">
                    <input class="erp-input" name="category" placeholder="Category" required>
                    <input class="erp-input" type="number" step="0.01" min="0.01" name="amount" placeholder="Amount" required>
                </div>
                <input class="erp-input" type="date" name="expense_date" value="{{ now()->format('Y-m-d') }}" required>
                <textarea class="erp-input min-h-20" name="notes" placeholder="Notes"></textarea>
                <button class="erp-btn w-full">Save Expense</button>
            </form>
            <div class="mt-6 rounded-3xl bg-slate-50 p-4 dark:bg-slate-950">
                <div class="font-black">Daily Closing</div>
                <div class="mt-2 grid gap-2 text-sm">
                    <div class="flex justify-between"><span>Sales</span><strong>Rs.{{ number_format($dailyClosing['sales'], 2) }}</strong></div>
                    <div class="flex justify-between"><span>Purchases</span><strong>Rs.{{ number_format($dailyClosing['purchases'], 2) }}</strong></div>
                    <div class="flex justify-between"><span>Expenses</span><strong>Rs.{{ number_format($dailyClosing['expenses'], 2) }}</strong></div>
                </div>
            </div>
        </div>
        <div class="erp-card overflow-hidden p-0">
            <div class="p-5 text-xl font-black">Expense Records</div>
            <div class="overflow-x-auto">
                <table class="erp-table">
                    <thead><tr><th>Date</th><th>Title</th><th>Category</th><th>Amount</th></tr></thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($expenses as $expense)
                            <tr><td>{{ $expense->expense_date->format('Y-m-d') }}</td><td>{{ $expense->title }}</td><td>{{ $expense->category }}</td><td class="font-black">Rs.{{ number_format($expense->amount, 2) }}</td></tr>
                        @empty
                            <tr><td colspan="4" class="text-center">No expenses yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-200 p-4 dark:border-slate-800">{{ $expenses->links() }}</div>
        </div>
    </div>
</div>
@endsection
