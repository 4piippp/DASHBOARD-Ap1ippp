@extends('layouts.app')

@section('title', 'Insentif Sales')
@section('page-title', 'Perhitungan Insentif & Komisi Tim')

@section('content')
    <section class="hero-banner anim-in" style="--stagger: 0;" aria-label="Header halaman insentif">
        <div>
            <h1 class="hero-banner__title">Insentif &amp; Komisi Sales — Desember 2026</h1>
            <div class="hero-banner__sub">
                Komisi Dasar + Bonus Pencapaian Kuota (&ge;85% &amp; &ge;100%) + Bonus Penjualan Protection (10%) + Tunjangan Team Leader
            </div>
        </div>
        <div class="hero-banner__meta">
            <div>Total Pool Insentif: <strong class="fig">Rp {{ number_format($totalPool / 1000000, 1, ',', '.') }} jt</strong></div>
            <div style="opacity: 0.85;">200 Anggota · 3 Jabatan Sales</div>
        </div>
    </section>

    <section class="kpi-grid" aria-label="Ringkasan insentif">
        <div class="kpi-card anim-in" style="--stagger: 1;">
            <span class="kpi-card__label">TOTAL POOL INSENTIF</span>
            <span class="kpi-card__value fig">Rp {{ number_format($totalPool / 1000000, 1, ',', '.') }} jt</span>
            <span class="kpi-card__sub">Akumulasi seluruh 200 anggota MTD</span>
        </div>

        <div class="kpi-card kpi-card--info anim-in" style="--stagger: 2;">
            <span class="kpi-card__label">RATA-RATA PER ANGGOTA</span>
            <span class="kpi-card__value fig">Rp {{ number_format($avgIncentive / 1000000, 2, ',', '.') }} jt</span>
            <span class="kpi-card__sub">Estimasi payout bulan berjalan</span>
        </div>

        <div class="kpi-card kpi-card--success anim-in" style="--stagger: 3;">
            <span class="kpi-card__label">TOP EARNER INSENTIF</span>
            <span class="kpi-card__value fig">Rp {{ number_format(($topEarner['total_incentive'] ?? 0) / 1000000, 2, ',', '.') }} jt</span>
            <span class="kpi-card__sub">{{ $topEarner['name'] ?? '-' }} ({{ $topEarner['role_title'] ?? '-' }})</span>
        </div>

        <div class="kpi-card kpi-card--warning anim-in" style="--stagger: 4;">
            <span class="kpi-card__label">SKEMA BONUS AKTIF</span>
            <span class="kpi-card__value fig">4 Tier</span>
            <span class="kpi-card__sub">Base + Kuota 1.5% + Protection 10% + TL</span>
        </div>
    </section>

    <section class="well anim-in" style="--stagger: 5;" aria-label="Breakdown insentif per jabatan">
        <div class="well__head">
            <div>
                <h2 class="well__title">Ringkasan Insentif per Jabatan</h2>
                <span class="well__sub">Perbandingan Team Leader Sales, Sales Private Brand, dan Sales Supplier</span>
            </div>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Jabatan</th>
                        <th class="is-num">Jumlah Anggota</th>
                        <th class="is-num">Total Insentif</th>
                        <th class="is-num">Rata-rata / Anggota</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roleBreakdown as $rb)
                        <tr>
                            <td style="font-weight: 600;">{{ $rb['role'] }}</td>
                            <td class="is-num num">{{ $rb['count'] }}</td>
                            <td class="is-num num">Rp {{ number_format($rb['total_incentive'], 0, ',', '.') }}</td>
                            <td class="is-num num">Rp {{ number_format($rb['avg_incentive'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <form method="GET" action="{{ route('incentives.index') }}" class="filter-bar">
        <div class="field">
            <label for="inc_search" class="field__label">Cari nama atau kode sales</label>
            <input id="inc_search" name="search" type="text" class="input" value="{{ $search }}" placeholder="Contoh: SP-001 atau Raka">
        </div>

        <div class="field">
            <label for="inc_role" class="field__label">Filter Jabatan</label>
            <select id="inc_role" name="role" class="select">
                <option value="all" {{ $role === 'all' ? 'selected' : '' }}>Semua jabatan</option>
                @foreach ($roles as $r)
                    <option value="{{ $r }}" {{ $role === $r ? 'selected' : '' }}>{{ $r }}</option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; gap: var(--space-xs);">
            <button type="submit" class="btn btn--primary">Terapkan</button>
            <a href="{{ route('incentives.index') }}" class="btn btn--secondary">Reset</a>
        </div>
    </form>

    <section class="well anim-in" style="--stagger: 6;" aria-label="Rincian insentif anggota">
        <div class="well__head">
            <div>
                <h2 class="well__title">Rincian Insentif Sales ({{ $filtered->count() }} anggota)</h2>
                <span class="well__sub">Urut dari total insentif tertinggi</span>
            </div>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama &amp; Jabatan</th>
                        <th>Departemen</th>
                        <th class="is-num">Omset MTD</th>
                        <th class="is-num">Pencapaian</th>
                        <th class="is-num">Komisi Dasar</th>
                        <th class="is-num">Bonus Kuota</th>
                        <th class="is-num">Bonus Protection</th>
                        <th class="is-num">Override TL</th>
                        <th class="is-num">Total Insentif</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($filtered as $m)
                        <tr>
                            <td class="num" style="color: var(--accent); font-weight: 600;">{{ $m['code'] }}</td>
                            <td>
                                <div style="font-weight: 600;">{{ $m['name'] }}</div>
                                <div class="text-xs muted">{{ $m['role_title'] }} ({{ $m['commission_rate'] }}%)</div>
                            </td>
                            <td>{{ $m['region'] }}</td>
                            <td class="is-num num">Rp {{ number_format($m['revenue'], 0, ',', '.') }}</td>
                            <td class="is-num num">{{ $m['attainment'] }}%</td>
                            <td class="is-num num">Rp {{ number_format($m['base_commission'], 0, ',', '.') }}</td>
                            <td class="is-num num">Rp {{ number_format($m['quota_bonus'], 0, ',', '.') }}</td>
                            <td class="is-num num">
                                Rp {{ number_format($m['protection_bonus'], 0, ',', '.') }}
                                <span class="text-xs muted">({{ $m['protection_count'] }})</span>
                            </td>
                            <td class="is-num num">
                                @if ($m['leader_override'] > 0)
                                    Rp {{ number_format($m['leader_override'], 0, ',', '.') }}
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                            <td class="is-num num" style="font-weight: 700; color: var(--success);">
                                Rp {{ number_format($m['total_incentive'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
