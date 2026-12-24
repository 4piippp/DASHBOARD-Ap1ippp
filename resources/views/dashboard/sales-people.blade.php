@extends('layouts.app')

@section('title', 'Sales Person')
@section('page-title', 'Performa Sales Person')

@section('topbar-actions')
    <div class="seg-group" role="group" aria-label="Filter wilayah">
        <a href="{{ route('sales-people.index', ['region' => 'all']) }}" class="seg-btn {{ $region === 'all' ? 'is-active' : '' }}">Semua</a>
        @foreach ($regions as $reg)
            <a href="{{ route('sales-people.index', ['region' => $reg]) }}" class="seg-btn {{ $region === $reg ? 'is-active' : '' }}">{{ $reg }}</a>
        @endforeach
    </div>
    <button type="button" class="btn btn--primary" data-open-modal="new-sp-modal">Tambah sales</button>
@endsection

@section('content')
    @php
        $top3 = $salesPeople->take(3)->values();
    @endphp
    @if ($top3->count() > 0)
        <section class="podium-grid" aria-label="Top 3 penjualan sales person">
            @foreach ($top3 as $idx => $topSp)
                @php
                    $rank = $idx + 1;
                    $mRev = (int) ($topSp->month_revenue ?? 0);
                    $pct = $topSp->monthly_quota > 0 ? round(($mRev / $topSp->monthly_quota) * 100, 1) : 0;
                    $medalClass = $rank === 1 ? 'podium-card--gold' : ($rank === 2 ? 'podium-card--silver' : 'podium-card--bronze');
                @endphp
                <article class="podium-card {{ $medalClass }} anim-in" style="--stagger: {{ $rank }};">
                    <div class="podium-card__head">
                        <span class="podium-rank">#{{ $rank }} Top Sales</span>
                        <span class="num text-xs muted">{{ $topSp->code }}</span>
                    </div>
                    <div>
                        <div class="podium-card__name">{{ $topSp->name }}</div>
                        <div class="text-xs muted">{{ $topSp->role_title }} · {{ $topSp->region }}</div>
                    </div>
                    <div class="podium-card__stats">
                        <div>
                            <div class="text-xs muted">Omset MTD</div>
                            <div class="podium-card__val fig">Rp {{ number_format($mRev / 1000000, 1, ',', '.') }} jt</div>
                        </div>
                        <div style="text-align: right;">
                            <div class="text-xs muted">Order / Kuota</div>
                            <div class="num" style="font-weight: 700;">{{ $topSp->month_orders ?? 0 }} · {{ $pct }}%</div>
                        </div>
                    </div>
                    <div class="meter">
                        <span class="meter__fill {{ $pct >= 100 ? 'meter__fill--success' : '' }}" style="width: {{ min(100, $pct) }}%"></span>
                    </div>
                </article>
            @endforeach
        </section>
    @endif

    <div class="well">
        <div class="well__head">
            <div>
                <h2 class="well__title">Tim komersial &amp; pencapaian kuota (Desember 2026)</h2>
                <span class="well__sub">{{ $salesPeople->count() }} anggota aktif terdaftar</span>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama &amp; jabatan</th>
                        <th>Wilayah</th>
                        <th class="is-num">Order bln ini</th>
                        <th class="is-num">Omset bln ini</th>
                        <th class="is-num">Kuota bulanan</th>
                        <th>Pencapaian</th>
                        <th class="is-num">Est. komisi</th>
                        <th class="is-num">Total YTD</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($salesPeople as $sp)
                        @php
                            $mRev = (int) ($sp->month_revenue ?? 0);
                            $ytdRev = (int) ($sp->ytd_revenue ?? 0);
                            $pct = $sp->monthly_quota > 0 ? round(($mRev / $sp->monthly_quota) * 100, 1) : 0;
                            $commission = (int) round($mRev * ($sp->commission_rate / 100));
                        @endphp
                        <tr>
                            <td class="num" style="color: var(--color-accent);">{{ $sp->code }}</td>
                            <td>
                                <div style="color: var(--color-ink); font-weight: 500;">{{ $sp->name }}</div>
                                <div class="text-xs muted">{{ $sp->role_title }} · {{ $sp->email }}</div>
                            </td>
                            <td>{{ $sp->region }}</td>
                            <td class="is-num">{{ $sp->month_orders ?? 0 }}</td>
                            <td class="is-num" style="color: var(--color-ink);">Rp {{ number_format($mRev, 0, ',', '.') }}</td>
                            <td class="is-num">Rp {{ number_format($sp->monthly_quota, 0, ',', '.') }}</td>
                            <td style="min-width: 140px;">
                                <div style="display: flex; justify-content: space-between; font-size: var(--text-xs); margin-bottom: var(--space-3xs);">
                                    <span class="num">{{ $pct }}%</span>
                                </div>
                                <div class="meter">
                                    <span class="meter__fill {{ $pct >= 100 ? 'meter__fill--success' : '' }}" style="width: {{ min(100, $pct) }}%"></span>
                                </div>
                            </td>
                            <td class="is-num">
                                <div>Rp {{ number_format($commission, 0, ',', '.') }}</div>
                                <div class="text-xs muted">{{ $sp->commission_rate }}%</div>
                            </td>
                            <td class="is-num">Rp {{ number_format($ytdRev / 1000000, 1, ',', '.') }} jt</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal-backdrop" id="new-sp-modal" role="dialog" aria-modal="true" aria-labelledby="new-sp-title">
        <div class="modal-dialog">
            <div class="modal-dialog__head">
                <h3 id="new-sp-title">Tambah sales person baru</h3>
                <button type="button" class="btn btn--ghost btn--sm" data-close-modal="new-sp-modal">Tutup</button>
            </div>
            <form method="POST" action="{{ route('sales-people.store') }}" class="modal-dialog__body">
                @csrf
                <div class="form-grid-2">
                    <div class="field">
                        <label for="sp_name" class="field__label">Nama lengkap</label>
                        <input id="sp_name" name="name" type="text" class="input" required>
                    </div>
                    <div class="field">
                        <label for="sp_email" class="field__label">Email kerja</label>
                        <input id="sp_email" name="email" type="email" class="input" required>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="field">
                        <label for="sp_region" class="field__label">Departemen / Area</label>
                        <input id="sp_region" name="region" type="text" class="input" required placeholder="Flooring & Doorway">
                    </div>
                    <div class="field">
                        <label for="sp_role" class="field__label">Jabatan</label>
                        <select id="sp_role" name="role_title" class="select" required>
                            <option value="Team Leader Sales">Team Leader Sales</option>
                            <option value="Sales Private Brand">Sales Private Brand</option>
                            <option value="Sales Supplier">Sales Supplier</option>
                        </select>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="field">
                        <label for="sp_quota" class="field__label">Kuota bulanan (Rp)</label>
                        <input id="sp_quota" name="monthly_quota" type="number" min="1000000" value="180000000" class="input" required>
                    </div>
                    <div class="field">
                        <label for="sp_comm" class="field__label">Komisi (%)</label>
                        <input id="sp_comm" name="commission_rate" type="number" step="0.25" min="0.5" max="25" value="3.5" class="input" required>
                    </div>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: var(--space-sm);">
                    <button type="button" class="btn btn--secondary" data-close-modal="new-sp-modal">Batal</button>
                    <button type="submit" class="btn btn--primary">Simpan anggota</button>
                </div>
            </form>
        </div>
    </div>
@endsection
