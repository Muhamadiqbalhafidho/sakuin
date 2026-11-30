@extends('layouts.app')

@section('title', 'Transaksi Keuangan')

@section('content')

<div class="welcome-section">
    <div>
        <span class="eyebrow">PENCATATAN KEUANGAN</span>
        <h1>Transaksi Keuangan</h1>
        <p>Catat dan pantau aktivitas keuanganmu.</p>
    </div>
</div>

<div class="balance-card">
    <div>
        <p class="balance-label">Saldo tersedia</p>
        <h2>
            Rp{{ number_format(
                $summary['available_balance'], 0, ',', '.'
            ) }}
        </h2>
    </div>
</div>

<div class="transaction-tabs">

    <a href="{{ route('transactions.index') }}"
       class="{{ $filter === 'all' ? 'selected' : '' }}">
        Semua transaksi
    </a>

    <a href="{{ route('transactions.index', ['type' => 'income']) }}"
       class="{{ $filter === 'income' ? 'selected' : '' }}">
        Pemasukan
    </a>

    <a href="{{ route('transactions.index', ['type' => 'expense']) }}"
       class="{{ $filter === 'expense' ? 'selected' : '' }}">
        Pengeluaran
    </a>

</div>

@if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert-error">
        <strong>Transaksi belum dapat disimpan.</strong>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="transaction-page-grid">

    <section class="panel">

        <div class="panel-heading">
            <div>
                <h3>
                    Tambah {{ $formType === 'income'
                        ? 'Pemasukan' : 'Pengeluaran' }}
                </h3>

                <p>Lengkapi data transaksi berikut.</p>
            </div>
        </div>

        <form method="POST"
              action="{{ route('transactions.store') }}">

            @csrf

            <input type="hidden"
                   name="type"
                   value="{{ $formType }}">

            <div class="form-group">
                <label for="title">Nama transaksi</label>

                <input type="text"
                       id="title"
                       name="title"
                       maxlength="150"
                       value="{{ old('title') }}"
                       placeholder="Contoh: Uang saku"
                       required>
            </div>

            <div class="form-group">
                <label for="amount">Nominal (Rp)</label>

                <input type="number"
                       id="amount"
                       name="amount"
                       value="{{ old('amount') }}"
                       placeholder="Contoh: 50000"
                       min="1"
                       step="1"
                       required>
            </div>

            <div class="form-group">
                <label for="category_id">Kategori</label>

                <select name="category_id"
                        id="category_id"
                        required>

                    <option value="">Pilih kategori</option>

                    @foreach ($categories as $category)

                        <option value="{{ $category->id }}"
                            @selected(
                                old('category_id') == $category->id
                            )>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>
            </div>

            <div class="form-group">
                <label for="transaction_date">
                    Tanggal transaksi
                </label>

                <input type="date"
                       id="transaction_date"
                       name="transaction_date"
                       max="{{ now('Asia/Jakarta')->toDateString() }}"
                       value="{{ old(
                           'transaction_date',
                           now('Asia/Jakarta')->toDateString()
                       ) }}"
                       required>
            </div>

            <div class="form-group">
                <label for="notes">Catatan (opsional)</label>

                <textarea id="notes"
                          name="notes"
                          rows="3"
                          maxlength="1000"
                          placeholder="Tambahkan catatan...">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn-primary">
                Simpan transaksi
            </button>

        </form>

    </section>

    <section class="panel">

        <div class="panel-heading">
            <div>
                <h3>Riwayat Transaksi</h3>
                <p>Daftar aktivitas keuanganmu.</p>
            </div>
        </div>

        @forelse ($transactions as $transaction)

            <div class="transaction-item">

                <div class="transaction-symbol
                    {{ $transaction->type === 'income'
                        ? 'income-icon' : 'expense-icon' }}">

                    {{ $transaction->type === 'income'
                        ? '↙' : '↗' }}

                </div>

                <div class="transaction-information">

                    <strong>{{ $transaction->title }}</strong>

                    <small>
                        {{ $transaction->category->name }}
                        ·
                        {{ $transaction->transaction_date->format('d/m/Y') }}
                    </small>

                </div>

                <strong class="transaction-amount
                    {{ $transaction->type === 'income'
                        ? 'text-income' : 'text-expense' }}">

                    {{ $transaction->type === 'income'
                        ? '+' : '-' }}

                    Rp{{ number_format(
                        $transaction->amount, 0, ',', '.'
                    ) }}

                </strong>

            </div>

        @empty

            <div class="empty-state">
                <div class="empty-icon">⇄</div>
                <h4>Belum ada transaksi</h4>
                <p>Mulai catat aktivitas keuanganmu.</p>
            </div>

        @endforelse

        <div class="pagination-simple">

            @if ($transactions->previousPageUrl())
                <a href="{{ $transactions->previousPageUrl() }}">
                    Sebelumnya
                </a>
            @endif

            <span>
                Halaman {{ $transactions->currentPage() }}
                dari {{ $transactions->lastPage() }}
            </span>

            @if ($transactions->nextPageUrl())
                <a href="{{ $transactions->nextPageUrl() }}">
                    Selanjutnya
                </a>
            @endif

        </div>

    </section>

</div>

@endsection
