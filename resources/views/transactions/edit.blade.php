@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')

<div class="welcome-section">

    <div>
        <span class="eyebrow">PENCATATAN KEUANGAN</span>

        <h1>Edit Transaksi</h1>

        <p>Perbarui informasi transaksi keuanganmu.</p>
    </div>

    <a href="{{ route('transactions.index') }}"
       class="btn-secondary">
        ← Kembali
    </a>

</div>

<div class="balance-card">
    <div>
        <p class="balance-label">Saldo tersedia saat ini</p>

        <h2>
            Rp{{ number_format(
                $summary['available_balance'], 0, ',', '.'
            ) }}
        </h2>
    </div>
</div>

@if ($errors->any())

    <div class="alert-error edit-alert">
        <strong>Perubahan belum dapat disimpan.</strong>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>

@endif

<div class="edit-page-grid">

    <section class="panel">

        <div class="panel-heading">
            <div>
                <h3>Informasi Transaksi</h3>
                <p>Ubah data yang diperlukan.</p>
            </div>
        </div>

        <form method="POST"
              action="{{ route('transactions.update', [
                  'id' => $transaction->id
              ]) }}">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label for="type">Jenis transaksi</label>

                <select name="type" id="type" required>

                    <option value="income"
                        @selected(old(
                            'type', $transaction->type
                        ) === 'income')>
                        Pemasukan
                    </option>

                    <option value="expense"
                        @selected(old(
                            'type', $transaction->type
                        ) === 'expense')>
                        Pengeluaran
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label for="title">Nama transaksi</label>

                <input type="text"
                       id="title"
                       name="title"
                       maxlength="150"
                       value="{{ old(
                           'title', $transaction->title
                       ) }}"
                       required>

            </div>

            <div class="form-group">

                <label for="amount">Nominal (Rp)</label>

                <input type="number"
                       id="amount"
                       name="amount"
                       min="1"
                       max="1000000000000"
                       step="1"
                       value="{{ old(
                           'amount', $transaction->amount
                       ) }}"
                       required>

            </div>

            <div class="form-group">

                <label for="category_id">Kategori</label>

                <select name="category_id"
                        id="category_id"
                        required>

                    <option value="">Pilih kategori</option>

                    @foreach ($categories as $type => $items)

                        <optgroup
                            data-type="{{ $type }}"
                            label="{{ $type === 'income'
                                ? 'Pemasukan' : 'Pengeluaran' }}">

                            @foreach ($items as $category)

                                <option value="{{ $category->id }}"
                                    @selected(old(
                                        'category_id',
                                        $transaction->category_id
                                    ) == $category->id)>

                                    {{ $category->name }}

                                </option>

                            @endforeach

                        </optgroup>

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
                           $transaction->transaction_date->format('Y-m-d')
                       ) }}"
                       required>

            </div>

            <div class="form-group">

                <label for="notes">Catatan (opsional)</label>

                <textarea name="notes"
                          id="notes"
                          rows="4"
                          maxlength="1000">{{ old(
                    'notes', $transaction->notes
                ) }}</textarea>

            </div>

            <div class="form-actions">

                <a href="{{ route('transactions.index') }}"
                   class="btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </section>

    <section class="panel">

        <div class="panel-heading">
            <h3>Ringkasan Transaksi Lama</h3>
        </div>

        <div class="detail-row">
            <span>Nama transaksi</span>
            <strong>{{ $transaction->title }}</strong>
        </div>

        <div class="detail-row">
            <span>Jenis</span>

            <strong class="{{ $transaction->type === 'income'
                ? 'text-income' : 'text-expense' }}">

                {{ $transaction->type === 'income'
                    ? 'Pemasukan' : 'Pengeluaran' }}

            </strong>
        </div>

        <div class="detail-row">
            <span>Nominal lama</span>

            <strong>
                Rp{{ number_format(
                    $transaction->amount, 0, ',', '.'
                ) }}
            </strong>
        </div>

        <div class="detail-row">
            <span>Kategori</span>
            <strong>{{ $transaction->category->name }}</strong>
        </div>

        <div class="detail-row">
            <span>Tanggal</span>

            <strong>
                {{ $transaction->transaction_date->format('d/m/Y') }}
            </strong>
        </div>

        <div class="finance-tip">
            <strong>Perhatian</strong>

            <p>
                Perubahan transaksi akan memengaruhi saldo
                dan laporan keuangan. Perubahan akan ditolak
                apabila menyebabkan saldo negatif.
            </p>
        </div>

    </section>

</div>

@endsection

@push('scripts')

<script>
    const typeSelect = document.getElementById('type');
    const categorySelect = document.getElementById('category_id');

    function filterCategories() {
        const groups = categorySelect.querySelectorAll('optgroup');

        groups.forEach(function (group) {
            const visible = group.dataset.type === typeSelect.value;

            group.hidden = !visible;
            group.disabled = !visible;

            group.querySelectorAll('option').forEach(function (option) {
                option.disabled = !visible;

                if (!visible && option.selected) {
                    categorySelect.value = '';
                }
            });
        });
    }

    typeSelect.addEventListener('change', filterCategories);

    filterCategories();
</script>

@endpush
