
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

{{-- Notifikasi berhasil --}}
@if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- Notifikasi kesalahan --}}
@if ($errors->any())
    <div class="alert-error">
        <strong>Permintaan belum dapat diproses.</strong>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="transaction-page-grid">

    {{-- FORM TAMBAH TRANSAKSI --}}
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

            {{-- Nama transaksi --}}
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

            {{-- Nominal transaksi --}}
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

            {{-- Kategori transaksi --}}
            <div class="form-group">

                <label for="category_id">Kategori</label>

                <select name="category_id"
                        id="category_id"
                        required>

                    <option value="">Pilih kategori</option>

                    @foreach ($categories as $category)

                        <option value="{{ $category->id }}"
                            @selected(old('category_id') == $category->id)>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- Tanggal transaksi --}}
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

            {{-- Catatan transaksi --}}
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

    {{-- RIWAYAT TRANSAKSI --}}
    <section class="panel">

        <div class="panel-heading">
            <div>
                <h3>Riwayat Transaksi</h3>
                <p>Daftar aktivitas keuanganmu.</p>
            </div>
        </div>

        @forelse ($transactions as $transaction)

            <div class="transaction-item transaction-with-actions">

                {{-- Ikon transaksi --}}
                <div class="transaction-symbol
                    {{ $transaction->type === 'income'
                        ? 'income-icon' : 'expense-icon' }}">

                    {{ $transaction->type === 'income'
                        ? '↙' : '↗' }}

                </div>

                {{-- Informasi transaksi --}}
                <div class="transaction-information">

                    <strong>{{ $transaction->title }}</strong>

                    <small>

                        {{ $transaction->category?->name
                            ?? 'Tanpa kategori' }}

                        ·

                        {{ $transaction->transaction_date->format('d/m/Y') }}

                    </small>

                </div>

                {{-- Nominal transaksi --}}
                <strong class="transaction-amount
                    {{ $transaction->type === 'income'
                        ? 'text-income' : 'text-expense' }}">

                    {{ $transaction->type === 'income' ? '+' : '-' }}

                    Rp{{ number_format(
                        $transaction->amount, 0, ',', '.'
                    ) }}

                </strong>

                {{-- Tombol aksi transaksi --}}
                <div class="transaction-actions">

                    {{-- Tombol edit --}}
                    <a href="{{ route('transactions.edit', [
                            'id' => $transaction->id
                        ]) }}"
                       class="btn-edit"
                       title="Edit transaksi"
                       aria-label="Edit transaksi">

                        <svg width="17"
                             height="17"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <path d="M12 20h9"/>

                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L9 17l-4 1 1-4z"/>

                        </svg>

                    </a>

                    {{-- Tombol hapus --}}
                    <form method="POST"
                          action="{{ route('transactions.destroy', [
                              'id' => $transaction->id
                          ]) }}"
                          onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Saldo akan dihitung ulang.');">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn-delete"
                                title="Hapus transaksi"
                                aria-label="Hapus transaksi">

                            <svg width="17"
                                 height="17"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8">

                                <path d="M3 6h18"/>
                                <path d="M8 6V3h8v3"/>
                                <path d="M19 6l-1 15H6L5 6"/>
                                <path d="M10 10v7M14 10v7"/>

                            </svg>

                        </button>

                    </form>

                </div>

            </div>

        @empty

            {{-- Tampilan apabila transaksi masih kosong --}}
            <div class="empty-state">

                <div class="empty-icon">⇄</div>

                <h4>Belum ada transaksi</h4>

                <p>Mulai catat aktivitas keuanganmu.</p>

            </div>

        @endforelse

        {{-- PAGINATION --}}
        @if ($transactions->hasPages())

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

        @endif

    </section>

</div>

@endsection
