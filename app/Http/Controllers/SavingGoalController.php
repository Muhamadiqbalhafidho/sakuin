<?php

namespace App\Http\Controllers;

use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SavingGoalController extends Controller
{
    public function index(FinanceService $finance): View
    {
        $user = $finance->owner();

        $goals = $user->savingGoals()
            ->withSum([
                'movements as deposit_total' => function ($query) {
                    $query->where('type', 'deposit');
                },
            ], 'amount')
            ->withSum([
                'movements as withdrawal_total' => function ($query) {
                    $query->where('type', 'withdrawal');
                },
            ], 'amount')
            ->latest()
            ->get();

        return view('saving-goals.index', [
            'goals' => $goals,
            'summary' => $finance->summary($user),
        ]);
    }

    public function store(
        Request $request,
        FinanceService $finance
    ): RedirectResponse {
        $data = $this->validateGoal($request);

        $finance->owner()
            ->savingGoals()
            ->create($data);

        return redirect()
            ->route('saving-goals.index')
            ->with('success', 'Target tabungan berhasil dibuat.');
    }

    public function update(
        Request $request,
        int $id,
        FinanceService $finance
    ): RedirectResponse {
        $data = $this->validateGoal($request);

        $goal = $finance->owner()
            ->savingGoals()
            ->findOrFail($id);

        $goal->update($data);

        return redirect()
            ->route('saving-goals.index')
            ->with('success', 'Target tabungan berhasil diperbarui.');
    }

    public function movement(
        Request $request,
        int $id,
        FinanceService $finance
    ): RedirectResponse {
        $data = $request->validate([
            'type' => 'required|in:deposit,withdrawal',
            'amount' => 'required|integer|min:1|max:1000000000000',
        ], [
            'amount.required' => 'Nominal wajib diisi.',
            'amount.integer' => 'Nominal harus berupa bilangan bulat.',
            'amount.min' => 'Nominal harus lebih dari nol.',
            'amount.max' => 'Nominal terlalu besar.',
        ]);

        $finance->moveSaving(
            $finance->owner(),
            $id,
            $data['type'],
            (int) $data['amount']
        );

        $message = $data['type'] === 'deposit'
            ? 'Setoran tabungan berhasil.'
            : 'Penarikan tabungan berhasil.';

        return redirect()
            ->route('saving-goals.index')
            ->with('success', $message);
    }

    public function destroy(
        int $id,
        FinanceService $finance
    ): RedirectResponse {
        $finance->deleteSavingGoal(
            $finance->owner(),
            $id
        );

        return redirect()
            ->route('saving-goals.index')
            ->with('success', 'Target tabungan berhasil dihapus.');
    }

    private function validateGoal(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:150',
            'target_amount' =>
                'required|integer|min:1|max:1000000000000',
        ], [
            'name.required' => 'Nama target wajib diisi.',
            'target_amount.required' => 'Nominal target wajib diisi.',
            'target_amount.integer' =>
                'Nominal harus berupa bilangan bulat.',
            'target_amount.min' =>
                'Nominal target harus lebih dari nol.',
        ]);
    }
}
