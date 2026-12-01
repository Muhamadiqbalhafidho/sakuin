<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Throwable;

class TransactionController extends Controller
{
    // GET: Ringkasan keuangan
    public function summary(FinanceService $finance): JsonResponse
    {
        return $this->execute(function () use ($finance) {

            $user = $finance->owner();

            return response()->json([
                'success' => true,
                'message' => 'Ringkasan keuangan berhasil diambil.',
                'data' => $finance->summary($user),
            ], 200);

        });
    }

    // GET: Daftar transaksi
    public function index(FinanceService $finance): JsonResponse
    {
        return $this->execute(function () use ($finance) {

            $user = $finance->owner();

            $transactions = $user->transactions()
                ->with('category')
                ->orderByDesc('transaction_date')
                ->orderByDesc('id')
                ->paginate(10);

            return response()->json([
                'success' => true,
                'message' => 'Daftar transaksi berhasil diambil.',
                'data' => $transactions,
            ], 200);

        });
    }

    // GET: Detail transaksi
    public function show(
        int $id,
        FinanceService $finance
    ): JsonResponse {
        return $this->execute(function () use ($id, $finance) {

            $transaction = $finance->owner()
                ->transactions()
                ->with('category')
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Detail transaksi berhasil diambil.',
                'data' => $transaction,
            ], 200);

        });
    }

    // POST: Tambah transaksi
    public function store(
        Request $request,
        FinanceService $finance
    ): JsonResponse {
        return $this->execute(function () use ($request, $finance) {

            $data = $this->validatedData($request);

            $transaction = $finance->record(
                $finance->owner(),
                $data
            );

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil ditambahkan.',
                'data' => $transaction->load('category'),
            ], 201);

        });
    }

    // PUT: Edit transaksi
    public function update(
        Request $request,
        int $id,
        FinanceService $finance
    ): JsonResponse {
        return $this->execute(function () use (
            $request, $id, $finance
        ) {

            $data = $this->validatedData($request);

            $transaction = $finance->update(
                $finance->owner(),
                $id,
                $data
            );

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diperbarui.',
                'data' => $transaction->load('category'),
            ], 200);

        });
    }

    // DELETE: Hapus transaksi
    public function destroy(
        int $id,
        FinanceService $finance
    ): JsonResponse {
        return $this->execute(function () use ($id, $finance) {

            $finance->delete(
                $finance->owner(),
                $id
            );

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dihapus.',
            ], 200);

        });
    }

    // Validasi data transaksi
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'type' => 'required|in:income,expense',

            'title' => 'required|string|max:150',

            'amount' =>
                'required|integer|min:1|max:1000000000000',

            'category_id' =>
                'required|integer|exists:categories,id',

            'transaction_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:'
                    . now('Asia/Jakarta')->toDateString(),
            ],

            'notes' => 'nullable|string|max:1000',

        ], [
            'type.required' => 'Jenis transaksi wajib diisi.',
            'type.in' => 'Jenis transaksi tidak valid.',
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
    }

    // Error handling terpusat
    private function execute(callable $action): JsonResponse
    {
        try {

            return $action();

        } catch (ValidationException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $e->errors(),
            ], 422);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan.',
            ], 404);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server.',
            ], 500);

        }
    }
}
