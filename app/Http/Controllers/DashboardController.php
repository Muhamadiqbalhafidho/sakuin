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


        // Menentukan skala grafik
        $chartMax = max($monthlyIncome, $monthlyExpense, 1);

        // Tinggi batang grafik dalam persen
        $incomeHeight = ($monthlyIncome / $chartMax) * 100;

        $expenseHeight = ($monthlyExpense / $chartMax) * 100;

        // Persentase pengeluaran terhadap pemasukan
        $expensePercentage = $monthlyIncome > 0
            ? ($monthlyExpense / $monthlyIncome) * 100
            : null;


        return view('dashboard', [
            'totalBalance' => $summary['total_balance'],
            'availableBalance' => $summary['available_balance'],
            'totalSaving' => $summary['total_saving'],
            'monthlyIncome' => $monthlyIncome,
            'monthlyExpense' => $monthlyExpense,
            'recentTransactions' => $recentTransactions,
            'savingGoalCount' => $savingGoalCount,
            'currentMonth' => $now->locale('id')
                ->translatedFormat('F Y'),

            'chartMax' => $chartMax,
            'incomeHeight' => $incomeHeight,
            'expenseHeight' => $expenseHeight,
            'expensePercentage' => $expensePercentage,
        ]);
    }
}
