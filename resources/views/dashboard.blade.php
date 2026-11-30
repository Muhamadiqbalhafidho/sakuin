@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="welcome-section">

    <div>
        <span class="eyebrow">KEUANGAN PRIBADI</span>

        <h1>Halo, selamat datang! 👋</h1>

        <p>
            Yuk, kelola keuanganmu dan capai tujuanmu
            bersama SAKUIN.
        </p>
    </div>

    <div class="period-label">
        {{ $currentMonth }}
    </div>

</div>

<!-- Saldo utama -->
<div class="balance-card">

    <div>
        <p class="balance-label">Saldo tersedia</p>

        <h2>
            Rp{{ number_format($availableBalance, 0, ',', '.') }}
        </h2>

        <p class="balance-description">
            Uang yang dapat kamu gunakan
        </p>
    </div>

    <div class="balance-total">
        <span>Total uang dimiliki</span>

        <strong>
            Rp{{ number_format($totalBalance, 0, ',', '.') }}
        </strong>
    </div>

</div>

<!-- Ringkasan keuangan -->
<div class="summary-grid">

    <div class="summary-card">

        <div class="stat-icon income-icon">↙</div>

        <p>Pemasukan bulan ini</p>

        <h3 class="text-income">
            Rp{{ number_format($monthlyIncome, 0, ',', '.') }}
        </h3>

        <small>Uang yang masuk</small>

    </div>

    <div class="summary-card">

        <div class="stat-icon expense-icon">↗</div>

        <p>Pengeluaran bulan ini</p>

        <h3 class="text-expense">
            Rp{{ number_format($monthlyExpense, 0, ',', '.') }}
        </h3>

        <small>Uang yang digunakan</small>

    </div>

    <div class="summary-card">

        <div class="stat-icon saving-icon">◎</div>

        <p>Total tabungan</p>

        <h3 class="text-saving">
            Rp{{ number_format($totalSaving, 0, ',', '.') }}
        </h3>

        <small>Uang yang dialokasikan</small>

    </div>

</div>

<!-- Konten utama dashboard -->
<div class="dashboard-grid">

    <!-- Transaksi terbaru -->
    <section class="panel">

        <div class="panel-heading">

            <div>
                <h3>Transaksi Terbaru</h3>
                <p>Lima aktivitas keuangan terakhir.</p>
            </div>

        </div>

        @forelse ($recentTransactions as $transaction)

            <div class="transaction-item">

                <div class="transaction-symbol
                    {{ $transaction->type === 'income'
                        ? 'income-icon' : 'expense-icon' }}">

                    {{ $transaction->type === 'income' ? '↙' : '↗' }}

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

                    {{ $transaction->type === 'income' ? '+' : '-' }}
                    Rp{{ number_format($transaction->amount, 0, ',', '.') }}

                </strong>

            </div>

        @empty

            <div class="empty-state">

                <div class="empty-icon">⇄</div>

                <h4>Belum ada transaksi</h4>

                <p>
                    Transaksi pemasukan dan pengeluaran
                    yang kamu catat akan muncul di sini.
                </p>

            </div>

        @endforelse

    </section>

    <div class="right-panels">

        <!-- Target tabungan -->
        <section class="panel">

            <div class="panel-heading">
                <h3>Target Tabungan</h3>
                <span class="optional-label">Opsional</span>
            </div>

            @if ($savingGoalCount > 0)

                <h2 class="text-saving">
                    Rp{{ number_format($totalSaving, 0, ',', '.') }}
                </h2>

                <p class="muted">
                    {{ $savingGoalCount }} target tabungan
                </p>

            @else

                <div class="small-empty-state">
                    <div class="empty-icon">◎</div>
                    <h4>Belum ada target</h4>
                    <p>
                        Mulai menabung untuk sesuatu
                        yang ingin kamu capai.
                    </p>
                </div>

            @endif

        </section>

        <!-- Anggaran bulanan -->
        <section class="panel">

            <div class="panel-heading">
                <h3>Anggaran Bulanan</h3>
                <span class="optional-label">Opsional</span>
            </div>

            @if ($budget && $budget->amount > 0)

                @php
                    $percentage = ($monthlyExpense / $budget->amount) * 100;
                @endphp

                <strong>
                    Rp{{ number_format($monthlyExpense, 0, ',', '.') }}
                    /
                    Rp{{ number_format($budget->amount, 0, ',', '.') }}
                </strong>

                <progress
                    class="progress-bar
                        {{ $percentage >= 100 ? 'over-budget' : '' }}"
                    value="{{ min($percentage, 100) }}"
                    max="100"
                    aria-label="Penggunaan anggaran">
                </progress>

                <small class="muted">
                    {{ number_format($percentage, 1, ',', '.') }}%
                    anggaran terpakai
                </small>

            @else

                <div class="small-empty-state">
                    <div class="empty-icon">▤</div>
                    <h4>Anggaran belum diatur</h4>
                    <p>
                        Atur batas pengeluaran
                        agar keuangan lebih terkontrol.
                    </p>
                </div>

            @endif

        </section>

    </div>

</div>

<div class="finance-tip">
    <strong>💡 Tips SAKUIN</strong>

    <p>
        Mulailah dengan mencatat setiap pemasukan dan
        pengeluaran, sekecil apa pun nominalnya.
    </p>
</div>

@endsection
