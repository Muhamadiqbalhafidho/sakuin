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


    public function update(
        User $user,
        int $id,
        array $data
    ): Transaction {
        return DB::transaction(function () use ($user, $id, $data) {

            $lockedUser = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            $transaction = $lockedUser->transactions()
                ->findOrFail($id);

            $this->validateCategory($data);

            $summary = $this->summary($lockedUser);

            // Efek transaksi lama
            $oldEffect = $this->transactionEffect(
                $transaction->type,
                (int) $transaction->amount
            );

            // Efek transaksi baru
            $newEffect = $this->transactionEffect(
                $data['type'],
                (int) $data['amount']
            );

            // Hitung saldo setelah perubahan
            $newBalance = $summary['available_balance']
                - $oldEffect
                + $newEffect;

            if ($newBalance < 0) {
                throw ValidationException::withMessages([
                    'amount' =>
                        'Perubahan transaksi ditolak karena saldo tersedia tidak mencukupi.',
                ]);
            }

            $transaction->update($data);

            return $transaction->refresh();
        });
    }

    public function delete(User $user, int $id): void
    {
        DB::transaction(function () use ($user, $id) {

            $lockedUser = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            $transaction = $lockedUser->transactions()
                ->findOrFail($id);

            $summary = $this->summary($lockedUser);

            $oldEffect = $this->transactionEffect(
                $transaction->type,
                (int) $transaction->amount
            );

            $newBalance = $summary['available_balance']
                - $oldEffect;

            if ($newBalance < 0) {
                throw ValidationException::withMessages([
                    'transaction' =>
                        'Transaksi tidak dapat dihapus karena akan menyebabkan saldo negatif.',
                ]);
            }

            $transaction->delete();
        });
    }

    private function transactionEffect(
        string $type,
        int $amount
    ): int {
        $transaction = match ($type) {
            'income' => new Income($amount),

            'expense' => new Expense($amount),

            default => throw ValidationException::withMessages([
                'type' => 'Jenis transaksi tidak valid.',
            ]),
        };

        return $transaction->applyTo(0);
    }

    private function validateCategory(array $data): void
    {
        $valid = Category::query()
            ->whereKey($data['category_id'])
            ->where('type', $data['type'])
            ->exists();

        if (!$valid) {
            throw ValidationException::withMessages([
                'category_id' =>
                    'Kategori tidak sesuai jenis transaksi.',
            ]);
        }
    }


}
