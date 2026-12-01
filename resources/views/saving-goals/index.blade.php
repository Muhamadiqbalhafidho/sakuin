@extends('layouts.app')

@section('title', 'Target Tabungan')

@section('content')

<div class="sakuin-saving-page">
</div>

<div class="balance-card saving-total-card">
    <div>
        <p class="balance-label">Total tabungan</p>
        <h2>Rp{{ number_format($summary['total_saving'], 0, ',', '.') }}</h2>
        <p class="balance-description">
            Total dana yang terkumpul dari seluruh target tabungan.
        </p>
    </div>
</div>

@if (session('success'))
    <div class="alert-success saving-alert">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert-error saving-alert">

        <strong>Permintaan belum dapat diproses.</strong>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>
@endif

<div class="saving-page-grid">

    <!-- FORM TARGET BARU -->

    <section class="panel saving-create-panel">

        <div class="panel-heading">
            <div>
                <h3>Buat Target Tabungan</h3>
                <p>Tentukan tujuan yang ingin kamu capai.</p>
            </div>
        </div>

        <form method="POST"
              action="{{ route('saving-goals.store') }}">

            @csrf

            <div class="form-group">

                <label for="name">Nama target</label>

                <input type="text"
                       id="name"
                       name="name"
                       maxlength="150"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Beli Laptop"
                       required>

            </div>

            <div class="form-group">

                <label for="target_amount">
                    Nominal target (Rp)
                </label>

                <input type="number"
                       id="target_amount"
                       name="target_amount"
                       min="1"
                       max="1000000000000"
                       step="1"
                       value="{{ old('target_amount') }}"
                       placeholder="Contoh: 5000000"
                       required>

            </div>

            <button type="submit" class="btn-primary">
                + Buat Target
            </button>

        </form>

        <div class="finance-tip">
            <strong>💡 Tips SAKUIN</strong>

            <p>
                Menabung tidak harus langsung banyak.
                Mulailah sesuai kemampuanmu.
            </p>
        </div>

    </section>

    <!-- DAFTAR TARGET -->

    <section class="saving-list" aria-label="Daftar target tabungan">

        @forelse ($goals as $goal)

            @php
                $collected = (int) $goal->deposit_total
                    - (int) $goal->withdrawal_total;

                $percentage = $goal->target_amount > 0
                    ? ($collected / $goal->target_amount) * 100
                    : 0;

                $remaining = max(
                    0, $goal->target_amount - $collected
                );
            @endphp

            <article class="panel saving-card">

                <div class="saving-card-header">

                    <div class="saving-card-identity">
                        <span class="saving-target-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7">
                                <circle cx="12" cy="12" r="9"/>
                                <circle cx="12" cy="12" r="5"/>
                                <circle cx="12" cy="12" r="1"/>
                            </svg>
                        </span>
                        <div class="saving-card-title">
                        <h3>{{ $goal->name }}</h3>

                        <small class="muted">
                            Target Rp{{ number_format(
                                $goal->target_amount, 0, ',', '.'
                            ) }}
                        </small>
                        </div>
                    </div>

                    <span class="saving-status {{ $collected >= $goal->target_amount ? 'is-achieved' : '' }}">

                        {{ $collected >= $goal->target_amount
                            ? 'Tercapai'
                            : 'Sedang menabung' }}

                    </span>

                </div>

                <p class="saving-amount-label">Total terkumpul</p>
                <h2 class="saving-amount">
                    Rp{{ number_format($collected, 0, ',', '.') }}
                </h2>

                <div class="saving-progress-label">

                    <span>Progres tabungan</span>

                    <strong>
                        {{ number_format($percentage, 1, ',', '.') }}%
                    </strong>

                </div>

                <progress class="progress-bar"
                          value="{{ max(0, min($percentage, 100)) }}"
                          max="100"
                          aria-label="Progres target tabungan">
                </progress>

                <p class="muted saving-remaining">
                    Sisa target:
                    Rp{{ number_format($remaining, 0, ',', '.') }}
                </p>

                <!-- SETOR DAN TARIK TABUNGAN -->

                <form method="POST"
                      class="saving-movement-form"
                      action="{{ route('saving-goals.movement', [
                          'id' => $goal->id
                      ]) }}">

                    @csrf

                    <div class="form-group">

                        <label for="amount-{{ $goal->id }}">
                            Nominal (Rp)
                        </label>

                        <input type="number"
                               id="amount-{{ $goal->id }}"
                               name="amount"
                               min="1"
                               max="1000000000000"
                               step="1"
                               placeholder="Masukkan nominal"
                               required>

                    </div>

                    <div class="saving-buttons">

                        <button type="submit"
                                name="type"
                                value="deposit"
                                class="btn-primary">
                            + Setor Tabungan
                        </button>

                        <button type="submit"
                                name="type"
                                value="withdrawal"
                                class="btn-secondary">
                            − Tarik Tabungan
                        </button>

                    </div>

                </form>

                <div class="saving-card-actions">
                <!-- EDIT TARGET -->

                <details class="saving-details">

                    <summary>
                        <svg width="17" height="17"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L9 17l-4 1 1-4z"/>
                        </svg>

                        Edit Target
                    </summary>

                    <form method="POST"
                          action="{{ route('saving-goals.update', [
                              'id' => $goal->id
                          ]) }}">

                        @csrf
                        @method('PUT')

                        <div class="form-group">

                            <label for="name-{{ $goal->id }}">
                                Nama target
                            </label>

                            <input type="text"
                                   id="name-{{ $goal->id }}"
                                   name="name"
                                   maxlength="150"
                                   value="{{ $goal->name }}"
                                   required>

                        </div>

                        <div class="form-group">

                            <label for="target-{{ $goal->id }}">
                                Nominal target
                            </label>

                            <input type="number"
                                   id="target-{{ $goal->id }}"
                                   name="target_amount"
                                   min="1"
                                   max="1000000000000"
                                   step="1"
                                   value="{{ $goal->target_amount }}"
                                   required>

                        </div>

                        <button type="submit" class="btn-primary">
                            Simpan Perubahan
                        </button>

                    </form>

                </details>

                <!-- HAPUS TARGET -->

                <form method="POST"
                      class="delete-goal-form"
                      action="{{ route('saving-goals.destroy', [
                          'id' => $goal->id
                      ]) }}"
                      onsubmit="return confirm('Yakin ingin menghapus target ini?');">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn-danger-outline">

                        <svg width="17" height="17"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <path d="M3 6h18"/>
                            <path d="M8 6V3h8v3"/>
                            <path d="M19 6l-1 15H6L5 6"/>
                            <path d="M10 10v7M14 10v7"/>

                        </svg>

                        Hapus Target

                    </button>

                </form>
                </div>

            </article>

        @empty

            <section class="panel">

                <div class="empty-state">

                    <div class="empty-icon">◎</div>

                    <h4>Belum ada target tabungan</h4>

                    <p>
                        Buat target tabungan pertamamu.
                        Kamu juga tetap bisa menggunakan
                        SAKUIN tanpa target tabungan.
                    </p>

                </div>

            </section>

        @endforelse

    </section>

</div>

</div>

<style>
/* SAKUIN — halaman target tabungan. Scoped agar tidak mengubah halaman lain. */
.sakuin-saving-page {
    min-width: 0;
    color: var(--text, #172b25);
}
.sakuin-saving-page .balance-card {
    margin-bottom: 24px;
}
.sakuin-saving-page .saving-total-card {
    padding: 22px 24px;
    min-height: 0;
}
.sakuin-saving-page .saving-total-card h2 {
    font-size: clamp(26px, 3vw, 36px);
    margin: 8px 0;
}
.sakuin-saving-page .saving-alert {
    margin: 0 0 18px;
}
.sakuin-saving-page .saving-page-grid {
    display: grid;
    grid-template-columns: minmax(0, 0.85fr) minmax(0, 1.35fr);
    align-items: start;
    gap: 24px;
    margin-top: 0;
}
.sakuin-saving-page .saving-create-panel,
.sakuin-saving-page .saving-card {
    min-width: 0;
    padding: 24px;
    border: 1px solid #e1e9e4;
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 3px 14px rgba(6, 78, 59, .035);
}
.sakuin-saving-page .saving-create-panel .finance-tip {
    margin-top: 20px;
    padding: 16px;
}
.sakuin-saving-page .saving-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
    min-width: 0;
}
.sakuin-saving-page .saving-list-heading {
    padding: 2px 2px 0;
}
.sakuin-saving-page .saving-list-heading h3 {
    font-size: 17px;
    margin: 0 0 5px;
    color: #172b25;
}
.sakuin-saving-page .saving-list-heading p {
    margin: 0;
    color: #64748b;
    font-size: 12px;
}
.sakuin-saving-page .saving-card-header {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}
.sakuin-saving-page .saving-card-identity {
    display: flex;
    align-items: center;
    gap: 12px;
    flex: 1 1 180px;
    min-width: 0;
}
.sakuin-saving-page .saving-target-icon {
    display: grid;
    place-items: center;
    width: 46px;
    height: 46px;
    flex: 0 0 46px;
    border-radius: 13px;
    background: #ecfdf5;
    color: #047857;
}
.sakuin-saving-page .saving-card-title {
    min-width: 0;
}
.sakuin-saving-page .saving-card-header h3 {
    margin: 0 0 5px;
    font-size: 18px;
    line-height: 1.4;
    color: #14382c;
    overflow-wrap: anywhere;
}
.sakuin-saving-page .saving-card-header small {
    display: block;
    overflow-wrap: anywhere;
}
.sakuin-saving-page .saving-status {
    display: inline-flex;
    align-items: center;
    padding: 7px 10px;
    background: #ecfdf5;
    color: #047857;
    font-size: 11px;
    font-weight: 600;
    border: 1px solid #d1fae5;
    border-radius: 999px;
    white-space: nowrap;
}
.sakuin-saving-page .saving-status.is-achieved {
    background: #dcfce7;
    color: #166534;
    border-color: #bbf7d0;
}
.sakuin-saving-page .saving-amount-label {
    font-size: 12px;
    color: #64748b;
    margin: 24px 0 5px;
}
.sakuin-saving-page .saving-amount {
    font-size: clamp(24px, 3vw, 32px);
    font-weight: 750;
    color: #047857;
    margin: 0 0 20px;
    line-height: 1.2;
    overflow-wrap: anywhere;
}
.sakuin-saving-page .saving-progress-label {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    color: #64748b;
}
.sakuin-saving-page .saving-progress-label strong {
    color: #047857;
}
.sakuin-saving-page .saving-card progress.progress-bar {
    appearance: none;
    -webkit-appearance: none;
    display: block;
    width: 100%;
    height: 10px;
    border: 0;
    border-radius: 999px;
    background: #e5eee9;
    overflow: hidden;
    margin: 10px 0;
}
.sakuin-saving-page .saving-card progress::-webkit-progress-bar {
    background: #e5eee9;
    border-radius: 999px;
}
.sakuin-saving-page .saving-card progress::-webkit-progress-value {
    background: linear-gradient(90deg, #047857, #10b981);
    border-radius: 999px;
}
.sakuin-saving-page .saving-card progress::-moz-progress-bar {
    background: #059669;
    border-radius: 999px;
}
.sakuin-saving-page .saving-remaining {
    margin: 0;
    line-height: 1.6;
    overflow-wrap: anywhere;
}
.sakuin-saving-page .saving-movement-form {
    margin: 20px 0 0;
    padding: 16px;
    background: #f8faf9;
    border: 1px solid #e5eae7;
    border-radius: 12px;
}
.sakuin-saving-page .saving-movement-form .form-group {
    margin-bottom: 12px;
}
.sakuin-saving-page .saving-buttons {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}
.sakuin-saving-page .saving-buttons button {
    width: 100%;
    min-width: 0;
    min-height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 11px 10px;
    font: inherit;
    font-size: 13px;
    font-weight: 600;
    border-radius: 9px;
    cursor: pointer;
    white-space: normal;
    text-align: center;
}
.sakuin-saving-page .saving-buttons .btn-primary {
    color: white;
    background: #047857;
    border: 1px solid #047857;
}
.sakuin-saving-page .saving-buttons .btn-primary:hover {
    background: #064e3b;
}
.sakuin-saving-page .saving-buttons .btn-secondary {
    color: #047857;
    background: white;
    border: 1px solid #a7d9c6;
}
.sakuin-saving-page .saving-buttons .btn-secondary:hover {
    background: #ecfdf5;
}
.sakuin-saving-page .saving-card-actions {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    align-items: start;
    margin-top: 16px;
}
.sakuin-saving-page .saving-details {
    margin: 0;
    border: 0;
    border-radius: 9px;
    overflow: hidden;
}
.sakuin-saving-page .saving-details[open] {
    grid-column: 1 / -1;
    border: 1px solid #dbeafe;
}
.sakuin-saving-page .saving-details summary,
.sakuin-saving-page .btn-danger-outline {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    min-height: 42px;
    padding: 10px 8px;
    font-size: 13px;
    font-weight: 600;
    text-align: center;
    border-radius: 9px;
    cursor: pointer;
    line-height: 1.4;
}
.sakuin-saving-page .saving-details summary {
    list-style: none;
    color: #2563eb;
    background: #eff6ff;
    border: 1px solid #dbeafe;
}
.sakuin-saving-page .saving-details summary::-webkit-details-marker {
    display: none;
}
.sakuin-saving-page .saving-details summary::marker {
    content: "";
}
.sakuin-saving-page .saving-details summary:hover {
    background: #dbeafe;
}
.sakuin-saving-page .saving-details[open] summary {
    border: 0;
    border-bottom: 1px solid #dbeafe;
    border-radius: 0;
}
.sakuin-saving-page .saving-details form {
    margin: 0;
    padding: 16px;
    background: white;
}
.sakuin-saving-page .delete-goal-form {
    margin: 0;
}
.sakuin-saving-page .btn-danger-outline {
    color: #dc2626;
    background: #fff5f5;
    border: 1px solid #fecaca;
}
.sakuin-saving-page .btn-danger-outline:hover {
    background: #fee2e2;
}
.sakuin-saving-page .saving-card-actions svg {
    flex-shrink: 0;
}
.sakuin-saving-page .saving-card-actions summary:focus-visible,
.sakuin-saving-page button:focus-visible {
    outline: 2px solid #047857;
    outline-offset: 2px;
}
@media (max-width: 1100px) {
    .sakuin-saving-page .saving-page-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 20px;
    }
}
@media (max-width: 768px) {
    .sakuin-saving-page .saving-create-panel,
    .sakuin-saving-page .saving-card {
        padding: 18px;
        border-radius: 14px;
    }
    .sakuin-saving-page .saving-movement-form {
        padding: 12px;
    }
    .sakuin-saving-page .saving-card-header h3 {
        font-size: 16px;
    }
}
@media (max-width: 400px) {
    .sakuin-saving-page .saving-buttons,
    .sakuin-saving-page .saving-card-actions {
        grid-template-columns: minmax(0, 1fr);
    }
    .sakuin-saving-page .saving-card-identity {
        flex-basis: 100%;
    }
}
</style>

@endsection
