<?php

namespace App\Http\Controllers;

use App\Services\FinanceService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(FinanceService $finance): View
    {
        $user = $finance->owner();
        $summary = $finance->summary($user);

        $now = now('Asia/Jakarta');

        $startOfMonth = $now->copy()
            ->startOfMonth()->toDateString();

        $endOfMonth = $now->copy()
            ->endOfMonth()->toDateString();

        $monthlyIncome = (int) $user->transactions()
            ->where('type', 'income')
            ->whereBetween('transaction_date', [
                $startOfMonth,
                $endOfMonth,
            ])
            ->sum('amount');

        $monthlyExpense = (int) $user->transactions()
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [
                $startOfMonth,
                $endOfMonth,
            ])
            ->sum('amount');

        $recentTransactions = $user->transactions()
            ->with('category')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $savingGoalCount = $user->savingGoals()->count();

        $budget = $user->budgets()
            ->where('month', $now->month)
            ->where('year', $now->year)
            ->first();

        return view('dashboard', [
            'totalBalance' => $summary['total_balance'],
            'availableBalance' => $summary['available_balance'],
            'totalSaving' => $summary['total_saving'],
            'monthlyIncome' => $monthlyIncome,
            'monthlyExpense' => $monthlyExpense,
            'recentTransactions' => $recentTransactions,
            'savingGoalCount' => $savingGoalCount,
            'budget' => $budget,
            'currentMonth' => $now->locale('id')
                ->translatedFormat('F Y'),
        ]);
    }
}
