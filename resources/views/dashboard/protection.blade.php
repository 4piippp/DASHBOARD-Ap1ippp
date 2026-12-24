@extends('layouts.app')

@section('title', 'Penjualan Protection')
@section('page-title', 'Penjualan Protection & Garansi Ekstra')

@section('topbar-actions')
    <button type="button" class="btn btn--primary" data-open-modal="new-protection-modal">
        Terbitkan polis protection
    </button>
@endsection

@section('content')
    <section class="hero-banner anim-in" style="--stagger: 0;" aria-label="Header penjualan protection">
        <div>
            <h1 class="hero-banner__title">Penjualan Protection — Garansi &amp; Proteksi Produk</h1>
            <div class="hero-banner__sub">
                Perlindungan ekstra untuk Flooring, Plumbing, Bathroom, Doorway, Kitchen, Hardware Sanitary &amp; Appliances
            </div>
        </div>
        <div class="hero-banner__meta">
            <div>Attach Rate: <strong class="fig">{{ $attachRate }}%</strong></div>
            <div style="opacity: 0.85;">Total Polis: {{ number_format($totalPolicies, 0, ',', '.') }} · Periode Des 2026</div>
        </div>
    </section>

    <section class="kpi-grid" aria-label="Ringkasan penjualan protection">
        <div class="kpi-card anim-in" style="--stagger: 1;">
            <span class="kpi-card__label">TOTAL POLIS PROTECTION</span>
            <span class="kpi-card__value fig">{{ number_format($totalPolicies, 0, ',', '.') }}</span>
            <span class="kpi-card__sub">Polis proteksi diterbitkan MTD</span>
        </div>

        <div class="kpi-card kpi-card--success anim-in" style="--stagger: 2;">
            <span class="kpi-card__label">OMSET PROTECTION</span>
            <span class="kpi-card__value fig">Rp {{ number_format($totalPremium / 1000000, 1, ',', '.') }} jt</span>
            <span class="kpi-card__sub">Total premi garansi ekstra</span>
        </div>

        <div class="kpi-card kpi-card--info anim-in" style="--stagger: 3;">
            <span class="kpi-card__label">ATTACH RATE</span>
            <span class="kpi-card__value fig">{{ $attachRate }}%</span>
            <span class="kpi-card__sub">Rasio transaksi dengan proteksi</span>
        </div>

        <div class="kpi-card kpi-card--warning anim-in" style="--stagger: 4;">
            <span class="kpi-card__label">POLIS AKTIF / KLAIM</span>
            <span class="kpi-card__value fig">{{ $activePolicies }} / {{ $claimedPolicies }}</span>
            <span class="kpi-card__sub">Polis terlindungi vs klaim diproses</span>
        </div>
    </section>

    <section class="well anim-in" style="--stagger: 5;" aria-label="Ringkasan per paket protection">
        <div class="well__head">
            <div>
                <h2 class="well__title">Performa Paket Protection</h2>
                <span class="well__sub">Distribusi polis dan premi berdasarkan kategori produk bahan bangunan</span>
            </div>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Paket Protection</th>
                        <th class="is-num">Jumlah Polis</th>
                        <th class="is-num">Total Premi</th>
                        <th class="is-num">Kontribusi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($planBreakdown as $row)
                        @php
                            $share = $totalPremium > 0 ? round(($row->total_premium / $totalPremium) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td style="font-weight: 600;">{{ $row->plan_name }}</td>
                            <td class="is-num num">{{ number_format($row->total_policies, 0, ',', '.') }}</td>
                            <td class="is-num num">Rp {{ number_format($row->total_premium, 0, ',', '.') }}</td>
                            <td class="is-num num">{{ $share }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <form method="GET" action="{{ route('protection.index') }}" class="filter-bar">
        <div class="field">
            <label for="plan_filter" class="field__label">Paket Protection</label>
            <select id="plan_filter" name="plan" class="select">
                <option value="all" {{ $plan === 'all' ? 'selected' : '' }}>Semua paket</option>
                @foreach ($plans as $p)
                    <option value="{{ $p }}" {{ $plan === $p ? 'selected' : '' }}>{{ $p }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="status_filter" class="field__label">Status Polis</label>
            <select id="status_filter" name="status" class="select">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua status</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="claimed" {{ $status === 'claimed' ? 'selected' : '' }}>Klaim</option>
            </select>
        </div>

        <div style="display: flex; gap: var(--space-xs);">
            <button type="submit" class="btn btn--primary">Terapkan</button>
            <a href="{{ route('protection.index') }}" class="btn btn--secondary">Reset</a>
        </div>
    </form>

    <section class="well anim-in" style="--stagger: 6;" aria-label="Daftar polis protection">
        <div class="well__head">
            <div>
                <h2 class="well__title">Ledger Polis Penjualan Protection</h2>
                <span class="well__sub">Menampilkan {{ $protections->count() }} dari {{ $protections->total() }} polis</span>
            </div>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No. Polis</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Produk &amp; Merek</th>
                        <th>Paket Protection</th>
                        <th>Sales Person</th>
                        <th class="is-num">Masa</th>
                        <th class="is-num">Premi</th>
                        <th class="is-num">Limit Klaim</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($protections as $item)
                        <tr>
                            <td class="num" style="color: var(--accent); font-weight: 600;">{{ $item->policy_no }}</td>
                            <td class="num">{{ $item->sold_at->format('d M Y') }}</td>
                            <td>
                                <div style="font-weight: 500;">{{ $item->customer_company }}</div>
                                <div class="text-xs muted">{{ $item->customer_name }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 500;">{{ $item->product->name ?? '-' }}</div>
                                <div class="text-xs muted">{{ $item->product->category ?? '-' }}</div>
                            </td>
                            <td>{{ $item->plan_name }}</td>
                            <td>
                                <div>{{ $item->salesPerson->name ?? '-' }}</div>
                                <div class="text-xs muted">{{ $item->salesPerson->role_title ?? '-' }}</div>
                            </td>
                            <td class="is-num num">{{ $item->coverage_months }} bln</td>
                            <td class="is-num num">Rp {{ number_format($item->premium_amount, 0, ',', '.') }}</td>
                            <td class="is-num num">Rp {{ number_format($item->coverage_limit / 1000000, 1, ',', '.') }} jt</td>
                            <td>
                                <span class="status-tag status-tag--{{ $item->status === 'active' ? 'paid' : ($item->status === 'claimed' ? 'processing' : 'pending') }}">
                                    {{ strtoupper($item->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($protections->hasPages())
            <div style="padding: 14px 18px; display: flex; justify-content: space-between; align-items: center;">
                <span class="text-xs muted">Halaman {{ $protections->currentPage() }} dari {{ $protections->lastPage() }}</span>
                <div style="display: flex; gap: 8px;">
                    @if ($protections->onFirstPage())
                        <span class="btn btn--secondary btn--sm" style="opacity: 0.5;">Sebelumnya</span>
                    @else
                        <a href="{{ $protections->previousPageUrl() }}" class="btn btn--secondary btn--sm">Sebelumnya</a>
                    @endif
                    @if ($protections->hasMorePages())
                        <a href="{{ $protections->nextPageUrl() }}" class="btn btn--secondary btn--sm">Berikutnya</a>
                    @else
                        <span class="btn btn--secondary btn--sm" style="opacity: 0.5;">Berikutnya</span>
                    @endif
                </div>
            </div>
        @endif
    </section>

    <div class="modal-backdrop" id="new-protection-modal" role="dialog" aria-modal="true" aria-labelledby="new-prot-title">
        <div class="modal-dialog">
            <div class="modal-dialog__head">
                <h3 id="new-prot-title">Terbitkan Polis Penjualan Protection</h3>
                <button type="button" class="btn btn--ghost btn--sm" data-close-modal="new-protection-modal">Tutup</button>
            </div>
            <form method="POST" action="{{ route('protection.store') }}" class="modal-dialog__body">
                @csrf
                <div class="form-grid-2">
                    <div class="field">
                        <label for="prot_company" class="field__label">Nama Pelanggan / Proyek</label>
                        <input id="prot_company" name="customer_company" type="text" class="input" required placeholder="Proyek Villa Kemang">
                    </div>
                    <div class="field">
                        <label for="prot_pic" class="field__label">Nama PIC</label>
                        <input id="prot_pic" name="customer_name" type="text" class="input" required placeholder="Bapak Andi">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="field">
                        <label for="prot_sp" class="field__label">Sales Person</label>
                        <select id="prot_sp" name="sales_person_id" class="select" required>
                            @foreach ($salesPeople as $sp)
                                <option value="{{ $sp->id }}">{{ $sp->code }} — {{ $sp->name }} ({{ $sp->role_title }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="prot_prod" class="field__label">Produk Dilindungi</label>
                        <select id="prot_prod" name="product_id" class="select" required>
                            @foreach ($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->name }} ({{ $prod->category }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="field">
                        <label for="prot_plan" class="field__label">Paket Protection</label>
                        <select id="prot_plan" name="plan_name" class="select" required>
                            <option value="Appliances Total Care+ 3 Tahun">Appliances Total Care+ 3 Tahun</option>
                            <option value="Sanitary Care+ 3 Tahun">Sanitary Care+ 3 Tahun</option>
                            <option value="Flooring & Tile Shield 5 Tahun">Flooring &amp; Tile Shield 5 Tahun</option>
                            <option value="Plumbing & Pump Guard 3 Tahun">Plumbing &amp; Pump Guard 3 Tahun</option>
                            <option value="Kitchen Built-in Protection 3 Tahun">Kitchen Built-in Protection 3 Tahun</option>
                            <option value="Smart Lock & Doorway Safe 2 Tahun">Smart Lock &amp; Doorway Safe 2 Tahun</option>
                            <option value="Hardware & Power Tools Care 2 Tahun">Hardware &amp; Power Tools Care 2 Tahun</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="prot_months" class="field__label">Masa Perlindungan (Bulan)</label>
                        <select id="prot_months" name="coverage_months" class="select" required>
                            <option value="12">12 Bulan</option>
                            <option value="24">24 Bulan</option>
                            <option value="36" selected>36 Bulan</option>
                            <option value="60">60 Bulan</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="field">
                        <label for="prot_premium" class="field__label">Premi Protection (Rp)</label>
                        <input id="prot_premium" name="premium_amount" type="number" min="50000" value="650000" class="input" required>
                    </div>
                    <div class="field">
                        <label for="prot_limit" class="field__label">Limit Klaim Maksimal (Rp)</label>
                        <input id="prot_limit" name="coverage_limit" type="number" min="500000" value="20000000" class="input" required>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: var(--space-sm);">
                    <button type="button" class="btn btn--secondary" data-close-modal="new-protection-modal">Batal</button>
                    <button type="submit" class="btn btn--primary">Terbitkan Polis</button>
                </div>
            </form>
        </div>
    </div>
@endsection
