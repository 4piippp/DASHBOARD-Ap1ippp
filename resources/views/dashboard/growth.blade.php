@extends('layouts.app')

@section('title', 'Omset & Growth')
@section('page-title', 'Analitik Omset & Growth 2026')

@section('topbar-actions')
    <a href="{{ route('sales.export') }}" class="btn btn--secondary">Ekspor CSV</a>
@endsection

@section('content')
    <section class="kpi-grid" aria-label="Ringkasan tahunan">
        <div class="kpi-card anim-in" style="--stagger: 0;">
            <span class="kpi-card__label">AKUMULASI OMSET YTD</span>
            <span class="kpi-card__value fig">Rp {{ number_format($totalYtdRevenue / 1000000000, 2, ',', '.') }} M</span>
            <span class="kpi-card__sub">12 bulan berjalan (2026)</span>
        </div>
        <div class="kpi-card kpi-card--success anim-in" style="--stagger: 1;">
            <span class="kpi-card__label">AKUMULASI LABA BERSIH</span>
            <span class="kpi-card__value fig">Rp {{ number_format($totalYtdProfit / 1000000000, 2, ',', '.') }} M</span>
            <span class="kpi-card__sub">Margin rata-rata {{ $totalYtdRevenue > 0 ? round(($totalYtdProfit / $totalYtdRevenue) * 100, 1) : 0 }}%</span>
        </div>
        <div class="kpi-card kpi-card--info anim-in" style="--stagger: 2;">
            <span class="kpi-card__label">TARGET TAHUNAN</span>
            <span class="kpi-card__value fig">Rp {{ number_format($totalYtdTarget / 1000000000, 2, ',', '.') }} M</span>
            <span class="kpi-card__sub">Total kuota 12 bulan</span>
        </div>
        <div class="kpi-card kpi-card--warning anim-in" style="--stagger: 3;">
            <span class="kpi-card__label">PENCAPAIAN YTD</span>
            <span class="kpi-card__value fig">
                {{ $totalYtdTarget > 0 ? round(($totalYtdRevenue / $totalYtdTarget) * 100, 1) : 0 }}%
            </span>
            <span class="kpi-card__sub">Realisasi terhadap kuota</span>
        </div>
    </section>

    <div class="well">
        <div class="well__head">
            <div>
                <h2 class="well__title">Rincian pertumbuhan bulanan (MoM)</h2>
                <span class="well__sub">Perbandingan omset aktual, laba bersih, target, dan pertumbuhan antar bulan</span>
            </div>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th class="is-num">Order</th>
                        <th class="is-num">Omset aktual</th>
                        <th class="is-num">Laba bersih</th>
                        <th class="is-num">Target</th>
                        <th class="is-num">Pencapaian</th>
                        <th class="is-num">Growth MoM</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($months as $row)
                        <tr>
                            <td style="color: var(--color-ink); font-weight: 500;">{{ $row['label'] }}</td>
                            <td class="is-num">{{ $row['orders'] }}</td>
                            <td class="is-num" style="color: var(--color-ink);">Rp {{ number_format($row['revenue'], 0, ',', '.') }}</td>
                            <td class="is-num">Rp {{ number_format($row['profit'], 0, ',', '.') }}</td>
                            <td class="is-num">Rp {{ number_format($row['target'], 0, ',', '.') }}</td>
                            <td class="is-num" style="color: {{ $row['attainment'] >= 100 ? 'var(--color-success)' : 'var(--color-accent)' }};">
                                {{ $row['attainment'] }}%
                            </td>
                            <td class="is-num">
                                @if ($row['mom_growth'] === null)
                                    <span class="muted">Basis awal</span>
                                @else
                                    <span class="{{ $row['mom_growth'] >= 0 ? 'delta-up' : 'delta-down' }}">
                                        {{ $row['mom_growth'] >= 0 ? '+' : '' }}{{ $row['mom_growth'] }}%
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <section class="panel-grid panel-grid--equal" aria-label="Distribusi wilayah dan kategori">
        <div class="well">
            <div class="well__head">
                <h2 class="well__title">Omset per wilayah</h2>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Wilayah</th>
                            <th class="is-num">Order</th>
                            <th class="is-num">Total omset</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($regionBreakdown as $reg)
                            <tr>
                                <td style="color: var(--color-ink);">{{ $reg->region }}</td>
                                <td class="is-num">{{ $reg->orders }}</td>
                                <td class="is-num">Rp {{ number_format($reg->revenue, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="well">
            <div class="well__head">
                <h2 class="well__title">Omset per kategori produk</h2>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th class="is-num">Omset</th>
                            <th class="is-num">Laba bersih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categoryBreakdown as $cat)
                            <tr>
                                <td style="color: var(--color-ink);">{{ $cat->category }}</td>
                                <td class="is-num">Rp {{ number_format($cat->revenue, 0, ',', '.') }}</td>
                                <td class="is-num" style="color: var(--color-accent);">Rp {{ number_format($cat->profit, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
