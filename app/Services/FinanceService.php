<?php

namespace App\Services;

use App\Models\User;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\SavingMovement;
use App\Domain\Finance\Income;
use App\Domain\Finance\Expense;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FinanceService
{
    public function owner(): User
    {
        return User::where(
            'email',
            'demo@sakuin.test'
        )->firstOrFail();
    }

    public function summary(User $user): array
    {
        $income = (int) $user->transactions()
            ->where('type', 'income')
            ->sum('amount');

        $expense = (int) $user->transactions()
            ->where('type', 'expense')
            ->sum('amount');

        $savingQuery = SavingMovement::whereHas(
            'savingGoal',
            function ($query) use ($user) {
                $query->withTrashed()
                    ->where('user_id', $user->id);
            }
        );

        $deposit = (int) (clone $savingQuery)
            ->where('type', 'deposit')
            ->sum('amount');

        $withdrawal = (int) (clone $savingQuery)
            ->where('type', 'withdrawal')
            ->sum('amount');

        $saving = $deposit - $withdrawal;
        $totalBalance = $income - $expense;

        return [
            'income' => $income,
            'expense' => $expense,
            'total_balance' => $totalBalance,
            'total_saving' => $saving,
            'available_balance' => $totalBalance - $saving,
        ];
    }

    public function record(
        User $user,
        array $data
    ): Transaction {
        return DB::transaction(function () use ($user, $data) {

            // Mengunci data pengguna selama transaksi
            $lockedUser = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            $categoryIsValid = Category::query()
                ->whereKey($data['category_id'])
                ->where('type', $data['type'])
                ->exists();

            if (!$categoryIsValid) {
                throw ValidationException::withMessages([
                    'category_id' =>
                        'Kategori tidak sesuai jenis transaksi.',
                ]);
            }

            $summary = $this->summary($lockedUser);

            $amount = (int) $data['amount'];

            // Implementasi polymorphism
            $transaction = match ($data['type']) {
                'income' => new Income($amount),
                'expense' => new Expense($amount),

                default => throw ValidationException::withMessages([
                    'type' => 'Jenis transaksi tidak valid.',
                ]),
            };

            $newBalance = $transaction->applyTo(
                $summary['available_balance']
            );

            if ($newBalance < 0) {
                throw ValidationException::withMessages([
                    'amount' =>
                        'Saldo tersedia tidak mencukupi.',
                ]);
            }

            return $lockedUser->transactions()->create($data);
        });
    }
}
