@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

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


<!-- FILTER PERIODE KEUANGAN -->

@if (session('filter_error'))
    <div class="alert-error period-alert">
        {{ session('filter_error') }}
    </div>
@endif

<section class="panel period-filter">

    <div class="period-filter-heading">

        <div class="period-filter-icon">

            <svg width="23" height="23"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <rect x="3" y="5"
                      width="18" height="16"
                      rx="2"/>

                <path d="M16 3v4M8 3v4M3 10h18"/>

            </svg>

        </div>

        <div>
            <h3>Periode Keuangan</h3>

            <p>
                Lihat ringkasan berdasarkan bulan dan tahun.
            </p>
        </div>

    </div>

    <form method="GET"
          action="{{ route('dashboard') }}"
          class="period-filter-form">

        <div class="period-field">

            <label for="filter-month">Bulan</label>

            <select name="month" id="filter-month">

                @foreach ($months as $number => $monthName)

                    <option value="{{ $number }}"
                        @selected($selectedMonth == $number)>

                        {{ $monthName }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="period-field">

            <label for="filter-year">Tahun</label>

            <select name="year" id="filter-year">

                @foreach ($years as $year)

                    <option value="{{ $year }}"
                        @selected($selectedYear == $year)>

                        {{ $year }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="period-filter-actions">

            <button type="submit"
                    class="btn-primary btn-filter">

                <svg width="17" height="17"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M4 5h16l-6 7v6l-4 2v-8z"/>

                </svg>

                Terapkan

            </button>

            <a href="{{ route('dashboard') }}"
               class="btn-secondary btn-reset">

                Reset

            </a>

        </div>

    </form>

</section>

<div class="period-summary-label">

    <span>Ringkasan Keuangan</span>

    <strong>{{ $currentMonth }}</strong>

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


<!-- GRAFIK KEUANGAN -->

<section class="panel finance-chart">

    <div class="chart-heading">

        <div>
            <h3>Grafik Keuangan</h3>

            <p>
                Perbandingan pemasukan dan pengeluaran
                periode {{ $currentMonth }}.
            </p>
        </div>

        <span class="chart-period">
            {{ $currentMonth }}
        </span>

    </div>

    <div class="chart-legend">

        <span>
            <i class="legend-income"></i>
            Pemasukan
        </span>

        <span>
            <i class="legend-expense"></i>
            Pengeluaran
        </span>

    </div>

    <div class="chart-area">

        <div class="chart-axis">

            @for ($i = 4; $i >= 0; $i--)

                <span>
                    Rp{{ number_format(
                        ($chartMax / 4) * $i,
                        0, ',', '.'
                    ) }}
                </span>

            @endfor

        </div>

        <div class="chart-plot">

            <div class="chart-column">

                <div class="chart-bar income-bar"
                     style="height: {{ $incomeHeight }}%;"
                     title="Rp{{ number_format(
                         $monthlyIncome, 0, ',', '.'
                     ) }}">
                </div>

            </div>

            <div class="chart-column">

                <div class="chart-bar expense-bar"
                     style="height: {{ $expenseHeight }}%;"
                     title="Rp{{ number_format(
                         $monthlyExpense, 0, ',', '.'
                     ) }}">
                </div>

            </div>

        </div>

    </div>

    <div class="chart-labels">

        <div>
            <span>Pemasukan</span>

            <strong class="text-income">
                Rp{{ number_format(
                    $monthlyIncome, 0, ',', '.'
                ) }}
            </strong>
        </div>

        <div>
            <span>Pengeluaran</span>

            <strong class="text-expense">
                Rp{{ number_format(
                    $monthlyExpense, 0, ',', '.'
                ) }}
            </strong>
        </div>

    </div>

    <div class="chart-insight">

        <div class="chart-insight-heading">

            <strong>Persentase Pengeluaran</strong>

            @if ($expensePercentage !== null)

                <strong>
                    {{ number_format(
                        $expensePercentage, 2, ',', '.'
                    ) }}%
                </strong>

            @endif

        </div>

        @if ($expensePercentage !== null)

            <div class="expense-track">

                <div class="expense-fill
                    {{ $expensePercentage >= 100
                        ? 'danger'
                        : ($expensePercentage >= 80
                            ? 'warning'
                            : 'safe') }}"

                     style="width: {{ min(
                         $expensePercentage, 100
                     ) }}%;">
                </div>

            </div>

            <p>
                @if ($expensePercentage >= 100)

                    Pengeluaran bulan ini telah mencapai
                    atau melebihi pemasukan.

                @elseif ($expensePercentage >= 80)

                    Pengeluaran mendekati jumlah pemasukan
                    bulan ini.

                @else

                    Pengeluaran masih di bawah pemasukan
                    bulan ini.

                @endif
            </p>

        @else

            <p>
                Persentase belum dapat dihitung karena
                belum ada pemasukan bulan ini.
            </p>

        @endif

    </div>

</section>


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
