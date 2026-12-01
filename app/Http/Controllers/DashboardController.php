<?php

namespace App\Http\Controllers;

use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(
        Request $request,
        FinanceService $finance
    ): View|RedirectResponse {

        $user = $finance->owner();

        $summary = $finance->summary($user);

        $now = now('Asia/Jakarta');

        // Validasi filter bulan dan tahun
        $validator = validator($request->query(), [
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:1000|max:' . $now->year,
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('dashboard')
                ->with(
                    'filter_error',
                    'Periode yang dipilih tidak valid.'
                );
        }

        // Default menggunakan bulan dan tahun sekarang
        $selectedMonth = (int) (
            $validator->validated()['month'] ?? $now->month
        );

        $selectedYear = (int) (
            $validator->validated()['year'] ?? $now->year
        );

        // Menentukan periode yang dipilih
        $period = $now->copy()->setDate(
            $selectedYear,
            $selectedMonth,
            1
        );

        $startOfMonth = $period->copy()
            ->startOfMonth()
            ->toDateString();

        $endOfMonth = $period->copy()
            ->endOfMonth()
            ->toDateString();

        // Query transaksi berdasarkan periode
        $periodTransactions = $user->transactions()
            ->whereBetween('transaction_date', [
                $startOfMonth,
                $endOfMonth,
            ]);

        // Pemasukan periode
        $monthlyIncome = (int) (clone $periodTransactions)
            ->where('type', 'income')
            ->sum('amount');

        // Pengeluaran periode
        $monthlyExpense = (int) (clone $periodTransactions)
            ->where('type', 'expense')
            ->sum('amount');

        // Lima transaksi terbaru pada periode pilihan
        $recentTransactions = (clone $periodTransactions)
            ->with('category')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        // Jumlah target tabungan saat ini
        $savingGoalCount = $user->savingGoals()->count();

        // Menentukan skala grafik
        $chartMax = max(
            $monthlyIncome,
            $monthlyExpense,
            4
        );

        $incomeHeight = ($monthlyIncome / $chartMax) * 100;

        $expenseHeight = ($monthlyExpense / $chartMax) * 100;

        // Mencegah pembagian dengan nol
        $expensePercentage = $monthlyIncome > 0
            ? ($monthlyExpense / $monthlyIncome) * 100
            : null;

        // Nama bulan dalam bahasa Indonesia
        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        // Mencari tahun transaksi paling awal
        $oldestDate = $user->transactions()
            ->min('transaction_date');

        $oldestYear = $oldestDate
            ? (int) substr((string) $oldestDate, 0, 4)
            : $now->year;

        // Minimal tersedia lima pilihan tahun,
        // termasuk tahun transaksi yang lebih lama
        $minimumYear = min(
            $now->year - 4,
            $oldestYear,
            $selectedYear
        );

        $years = range($now->year, $minimumYear);

        return view('dashboard', [

            // Saldo aktual, tidak mengikuti filter
            'totalBalance' => $summary['total_balance'],
            'availableBalance' => $summary['available_balance'],
            'totalSaving' => $summary['total_saving'],

            // Ringkasan berdasarkan periode
            'monthlyIncome' => $monthlyIncome,
            'monthlyExpense' => $monthlyExpense,
            'recentTransactions' => $recentTransactions,

            // Target tabungan aktual
            'savingGoalCount' => $savingGoalCount,

            // Data grafik
            'chartMax' => $chartMax,
            'incomeHeight' => $incomeHeight,
            'expenseHeight' => $expenseHeight,
            'expensePercentage' => $expensePercentage,

            // Data filter
            'months' => $months,
            'years' => $years,
            'selectedMonth' => $selectedMonth,
            'selectedYear' => $selectedYear,

            'currentMonth' => $period
                ->locale('id')
                ->translatedFormat('F Y'),
        ]);
    }
}
