<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SavingMovement;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Pengguna internal SAKUIN tanpa login
        $user = User::where(
            'email',
            'demo@sakuin.test'
        )->firstOrFail();

        $now = now('Asia/Jakarta');

        $startOfMonth = $now->copy()
            ->startOfMonth()->toDateString();

        $endOfMonth = $now->copy()
            ->endOfMonth()->toDateString();

        // Seluruh pemasukan
        $totalIncome = (int) $user->transactions()
            ->where('type', 'income')
            ->sum('amount');

        // Seluruh pengeluaran
        $totalExpense = (int) $user->transactions()
            ->where('type', 'expense')
            ->sum('amount');

        // Query tabungan milik pengguna
        $savingQuery = SavingMovement::whereHas(
            'savingGoal',
            function ($query) use ($user) {
                $query->where('user_id', $user->id);
            }
        );

        // Total setoran tabungan
        $totalDeposit = (int) (clone $savingQuery)
            ->where('type', 'deposit')
            ->sum('amount');

        // Total penarikan tabungan
        $totalWithdrawal = (int) (clone $savingQuery)
            ->where('type', 'withdrawal')
            ->sum('amount');

        // Perhitungan saldo
        $totalSaving = $totalDeposit - $totalWithdrawal;
        $totalBalance = $totalIncome - $totalExpense;
        $availableBalance = $totalBalance - $totalSaving;

        // Pemasukan bulan berjalan
        $monthlyIncome = (int) $user->transactions()
            ->where('type', 'income')
            ->whereBetween('transaction_date', [
                $startOfMonth,
                $endOfMonth,
            ])
            ->sum('amount');

        // Pengeluaran bulan berjalan
        $monthlyExpense = (int) $user->transactions()
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [
                $startOfMonth,
                $endOfMonth,
            ])
            ->sum('amount');

        // Lima transaksi terbaru
        $recentTransactions = $user->transactions()
            ->with('category')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        // Jumlah target tabungan
        $savingGoalCount = $user->savingGoals()->count();

        // Anggaran bulan berjalan
        $budget = $user->budgets()
            ->where('month', $now->month)
            ->where('year', $now->year)
            ->first();

        return view('dashboard', [
            'totalBalance' => $totalBalance,
            'availableBalance' => $availableBalance,
            'totalSaving' => $totalSaving,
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
