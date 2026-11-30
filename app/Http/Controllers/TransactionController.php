<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TransactionController extends Controller
{
    public function index(
        Request $request,
        FinanceService $finance
    ): View {
        $user = $finance->owner();

        $filter = $request->query('type', 'all');

        if (!in_array($filter, [
            'all', 'income', 'expense'
        ], true)) {
            $filter = 'all';
        }

        $formType = $filter === 'expense'
            ? 'expense'
            : 'income';

        $query = $user->transactions()
            ->with('category');

        if ($filter !== 'all') {
            $query->where('type', $filter);
        }

        $transactions = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::where('type', $formType)
            ->orderBy('name')
            ->get();

        return view('transactions.index', [
            'transactions' => $transactions,
            'categories' => $categories,
            'filter' => $filter,
            'formType' => $formType,
            'summary' => $finance->summary($user),
        ]);
    }

    public function store(
        Request $request,
        FinanceService $finance
    ): RedirectResponse {
        $data = $request->validate([
            'type' => [
                'required',
                'in:income,expense',
            ],

            'title' => [
                'required',
                'string',
                'max:150',
            ],

            'amount' => [
                'required',
                'integer',
                'min:1',
                'max:1000000000000',
            ],

            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'transaction_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:'
                    . now('Asia/Jakarta')->toDateString(),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'title.required' => 'Nama transaksi wajib diisi.',
            'amount.required' => 'Nominal wajib diisi.',
            'amount.integer' => 'Nominal harus berupa bilangan bulat.',
            'amount.min' => 'Nominal harus lebih dari nol.',
            'amount.max' => 'Nominal transaksi terlalu besar.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak ditemukan.',
            'transaction_date.required' => 'Tanggal wajib diisi.',
            'transaction_date.before_or_equal' =>
                'Tanggal tidak boleh melebihi hari ini.',
        ]);

        $finance->record(
            $finance->owner(),
            $data
        );

        return redirect()
            ->route('transactions.index', [
                'type' => $data['type'],
            ])
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }
}
