@extends('layouts.app')

@section('title', 'Command Center')
@section('page-title', 'Pencapaian Budget TY — ' . $periodLabel)

@section('topbar-actions')
    <div class="seg-group" role="group" aria-label="Pilih periode laporan">
        <a href="{{ route('dashboard', ['period' => 'month']) }}" class="seg-btn {{ $period === 'month' ? 'is-active' : '' }}">Bulan ini</a>
        <a href="{{ route('dashboard', ['period' => 'quarter']) }}" class="seg-btn {{ $period === 'quarter' ? 'is-active' : '' }}">Q4 2026</a>
        <a href="{{ route('dashboard', ['period' => 'year']) }}" class="seg-btn {{ $period === 'year' ? 'is-active' : '' }}">FY 2026</a>
    </div>
    <button type="button" class="btn btn--primary" data-open-modal="new-sale-modal">
        Catat penjualan
    </button>
@endsection

@section('content')
    <!-- Hero Banner matching Reference Screenshot -->
    <section class="hero-banner anim-in" style="--stagger: 0;" aria-label="Header dashboard komersial">
        <div>
            <h1 class="hero-banner__title">Dashboard by Ap1ippp</h1>
            <div class="hero-banner__sub">
                Halaman: Pencapaian Budget TY · Retail Bahan Bangunan · Omset Rp {{ number_format($omset / 1000000, 1, ',', '.') }} jt ({{ $targetAttainment }}% dari target)
            </div>
        </div>
        <div class="hero-banner__meta">
            <div>Periode TY: {{ $periodLabel }} (2026-12-01 s/d 2026-12-24)</div>
            <div style="opacity: 0.85;">Update: 24 Dec 2026 05:23 · 200 Anggota · 7 Kategori</div>
        </div>
    </section>

    <!-- 4 Glassmorph KPI Summary Cards -->
    <section class="kpi-grid" aria-label="Ringkasan pencapaian sales code">
        <div class="kpi-card anim-in" style="--stagger: 1;">
            <span class="kpi-card__label">TOTAL SALES CODE BERBUDGET</span>
            <span class="kpi-card__value fig" data-count="{{ $totalSalesCode }}">{{ $totalSalesCode }}</span>
            <span class="kpi-card__sub">Aktif bertransaksi TY (MTD): {{ $activeSalesCode }}</span>
        </div>

        <div class="kpi-card kpi-card--success anim-in" style="--stagger: 2;">
            <span class="kpi-card__label">TERCAPAI ≥ 100%</span>
            <span class="kpi-card__value fig" data-count="{{ $tercapaiCount }}">{{ $tercapaiCount }}</span>
            <span class="kpi-card__sub">Melebihi / mencapai target TY (MTD)</span>
        </div>

        <div class="kpi-card kpi-card--info anim-in" style="--stagger: 3;">
            <span class="kpi-card__label">MENDEKATI (80% – 99%)</span>
            <span class="kpi-card__value fig" data-count="{{ $mendekatiCount }}">{{ $mendekatiCount }}</span>
            <span class="kpi-card__sub">Potensi tembus 100% (MTD)</span>
        </div>

        <div class="kpi-card kpi-card--warning anim-in" style="--stagger: 4;">
            <span class="kpi-card__label">PERLU PERHATIAN (&lt; 80%)</span>
            <span class="kpi-card__value fig" data-count="{{ $perluPerhatianCount }}">{{ $perluPerhatianCount }}</span>
            <span class="kpi-card__sub">Butuh push target TY (MTD)</span>
        </div>
    </section>

    <!-- Top 15 Sales Code: Smooth Gradient Line + Area Chart with Percentage Pills -->
    <section class="well anim-in" style="--stagger: 5;" aria-label="Grafik persentase pencapaian budget">
        <div class="well__head">
            <div>
                <h2 class="well__title">Top 15 Sales Code — Persentase Pencapaian Budget TY</h2>
                <span class="well__sub">Garis referensi target 100% · Retail Bahan Bangunan · Total Omset Rp {{ number_format($omset, 0, ',', '.') }}</span>
            </div>
            <div style="display: flex; align-items: center; gap: 16px; font-size: 12px;">
                <span style="display: inline-flex; align-items: center; gap: 6px;">
                    <span style="width: 10px; height: 10px; border-radius: 999px; background: var(--success);"></span>
                    % Pencapaian Budget (MTD)
                </span>
                <span style="display: inline-flex; align-items: center; gap: 6px;">
                    <span style="width: 10px; height: 10px; border-radius: 999px; border: 2px solid var(--danger);"></span>
                    Target 100%
                </span>
            </div>
        </div>
        <div class="well__body">
            @php
                $chartItems = $top15Sales;
                $svgW = 1040;
                $svgH = 290;
                $padL = 48;
                $padR = 36;
                $padT = 32;
                $padB = 82;
                $plotW = $svgW - $padL - $padR;
                $plotH = $svgH - $padT - $padB;
                $maxPct = max(140, (int) ceil(($chartItems->max('attainment_pct') ?? 120) / 20) * 20);
                $n = max(1, $chartItems->count());
                $coords = [];
                foreach ($chartItems as $i => $item) {
                    $x = $n > 1 ? $padL + ($i * ($plotW / ($n - 1))) : $padL + ($plotW / 2);
                    $y = $padT + $plotH - (min($maxPct, $item['attainment_pct']) / $maxPct) * $plotH;
                    $coords[] = [
                        'x' => round($x, 1),
                        'y' => round($y, 1),
                        'pct' => $item['attainment_pct'],
                        'label' => '#' . ($i + 1) . ' ' . $item['name'],
                        'color' => $item['attainment_pct'] >= 100 ? 'var(--success)' : ($item['attainment_pct'] >= 80 ? 'var(--info)' : 'var(--warning)'),
                    ];
                }
                $linePoints = collect($coords)->map(fn($c) => $c['x'] . ',' . $c['y'])->implode(' ');
                $areaPoints = $padL . ',' . ($padT + $plotH) . ' ' . $linePoints . ' ' . ($coords[count($coords) - 1]['x'] ?? $padL) . ',' . ($padT + $plotH);
                $target100Y = round($padT + $plotH - ((100 / $maxPct) * $plotH), 1);
            @endphp
            <div class="table-wrap">
                <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" style="width: 100%; height: auto; display: block;" role="img" aria-label="Grafik persentase pencapaian budget Top 15 sales person">
                    <defs>
                        <linearGradient id="achLineGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#10b981" />
                            <stop offset="55%" stop-color="#0ea5e9" />
                            <stop offset="100%" stop-color="#f59e0b" />
                        </linearGradient>
                        <linearGradient id="achAreaGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#0ea5e9" stop-opacity="0.22" />
                            <stop offset="100%" stop-color="#0ea5e9" stop-opacity="0.01" />
                        </linearGradient>
                    </defs>

                    @for ($p = 0; $p <= $maxPct; $p += 20)
                        @php $gy = round($padT + $plotH - (($p / $maxPct) * $plotH), 1); @endphp
                        <line x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $svgW - $padR }}" y2="{{ $gy }}" stroke="var(--glass-rule)" stroke-width="1" />
                        <text x="{{ $padL - 8 }}" y="{{ $gy + 4 }}" text-anchor="end" fill="var(--text-muted)" font-size="10">{{ $p }}%</text>
                    @endfor

                    <!-- Target 100% Dashed Red Reference Line -->
                    <line x1="{{ $padL }}" y1="{{ $target100Y }}" x2="{{ $svgW - $padR }}" y2="{{ $target100Y }}" stroke="var(--danger)" stroke-width="1.5" stroke-dasharray="6 4" />

                    <!-- Smooth Area Fill -->
                    @if (count($coords) > 1)
                        <polygon points="{{ $areaPoints }}" fill="url(#achAreaGrad)" class="chart-area-anim" />
                        <polyline points="{{ $linePoints }}" fill="none" stroke="url(#achLineGrad)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="chart-line-anim" />
                    @endif

                    @foreach ($coords as $pt)
                        <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="4.5" fill="{{ $pt['color'] }}" stroke="#ffffff" stroke-width="2" />
                        <rect x="{{ $pt['x'] - 22 }}" y="{{ $pt['y'] - 23 }}" width="44" height="16" rx="6" fill="var(--glass-bg-strong)" stroke="{{ $pt['color'] }}" stroke-width="1" />
                        <text x="{{ $pt['x'] }}" y="{{ $pt['y'] - 12 }}" text-anchor="middle" fill="{{ $pt['color'] }}" font-size="9.5" font-weight="700">{{ number_format($pt['pct'], 1, ',', '.') }}%</text>
                        <text x="{{ $pt['x'] }}" y="{{ $padT + $plotH + 14 }}" text-anchor="end" transform="rotate(-24 {{ $pt['x'] }} {{ $padT + $plotH + 14 }})" fill="var(--text-sub)" font-size="9.5" font-weight="600">{{ $pt['label'] }}</text>
                    @endforeach
                </svg>
            </div>
        </div>
    </section>

    <!-- Pencapaian Sales Detail TY per Salescode Name vs Budget TY -->
    <section class="well anim-in" style="--stagger: 6;" aria-label="Detail pencapaian sales">
        <div class="well__head">
            <div>
                <h2 class="well__title">Pencapaian Sales Detail TY per Salescode Name vs Budget TY</h2>
                <span class="well__sub">Budget TY s/d Growth MTD · Klik filter untuk menyaring performa tim</span>
            </div>

            <div class="chip-row">
                <button type="button" class="chip is-active" data-filter-status="all">Semua ({{ $totalSalesCode }})</button>
                <button type="button" class="chip" data-filter-status="ready">Tercapai ({{ $tercapaiCount }})</button>
                <button type="button" class="chip" data-filter-status="near">Mendekati ({{ $mendekatiCount }})</button>
                <button type="button" class="chip" data-filter-status="warning">Perlu Push ({{ $perluPerhatianCount }})</button>
                <button type="button" class="chip chip--danger" data-filter-status="nosale">No Sale ({{ $noSaleCount }})</button>
                <input type="search" id="detail-search" class="input" style="width: 190px; min-height: 32px; padding: 4px 10px;" placeholder="Cari sales code…">
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table" id="sales-detail-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>SALESCODE NAME</th>
                        <th>ZONE</th>
                        <th>SCHEDULE</th>
                        <th class="is-num">BUDGET TY</th>
                        <th class="is-num">SALES TY</th>
                        <th class="is-num">GAP BUDGET</th>
                        <th>% PENCAPAIAN</th>
                        <th class="is-num">SALES LY (MTD)</th>
                        <th class="is-num">GROWTH MTD</th>
                        <th class="is-num">PENJUALAN (HARI INI)</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($salesDetails as $idx => $row)
                        @php
                            $barClass = $row['attainment_pct'] >= 100 ? 'meter__fill--success' : ($row['attainment_pct'] >= 80 ? 'meter__fill--warning' : 'meter__fill--danger');
                        @endphp
                        <tr data-status="{{ $row['status_key'] }}" data-nosale="{{ $row['today_sale'] == 0 ? '1' : '0' }}" data-name="{{ strtolower($row['name']) }}">
                            <td class="num">{{ $idx + 1 }}</td>
                            <td>
                                <div style="font-weight: 700; color: var(--accent);">{{ $row['name'] }}</div>
                                <div class="text-xs muted">{{ $row['code'] }} · {{ $row['role_title'] }}</div>
                            </td>
                            <td><span class="zone-pill">{{ $row['zone'] }}</span></td>
                            <td><span class="sched-dot sched-dot--{{ $row['schedule'] }}">{{ $row['schedule'] }}</span></td>
                            <td class="is-num">Rp {{ number_format($row['budget_ty'], 0, ',', '.') }}</td>
                            <td class="is-num" style="font-weight: 700; color: var(--text-main);">Rp {{ number_format($row['sales_ty'], 0, ',', '.') }}</td>
                            <td class="is-num {{ $row['gap_budget'] >= 0 ? 'delta-up' : 'delta-down' }}">
                                {{ $row['gap_budget'] >= 0 ? '+' : '' }}Rp {{ number_format($row['gap_budget'], 0, ',', '.') }}
                            </td>
                            <td style="min-width: 140px;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <div class="meter" style="flex: 1;">
                                        <span class="meter__fill {{ $barClass }}" style="width: {{ min(100, $row['attainment_pct']) }}%"></span>
                                    </div>
                                    <span class="num" style="font-weight: 700; min-width: 48px; text-align: right;">{{ number_format($row['attainment_pct'], 1, ',', '.') }}%</span>
                                </div>
                            </td>
                            <td class="is-num">Rp {{ number_format($row['sales_ly'], 0, ',', '.') }}</td>
                            <td class="is-num {{ $row['growth_mtd'] >= 0 ? 'delta-up' : 'delta-down' }}">
                                {{ $row['growth_mtd'] >= 0 ? '+' : '' }}{{ number_format($row['growth_mtd'], 1, ',', '.') }}%
                            </td>
                            <td class="is-num">
                                @if ($row['today_sale'] == 0)
                                    <span class="status-tag status-tag--nosale">No Sale</span>
                                @else
                                    <span class="num" style="font-weight: 600; color: var(--success);">Rp {{ number_format($row['today_sale'], 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="status-tag status-tag--{{ $row['status_key'] }}">{{ $row['status_label'] }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="padding: 14px 20px; border-top: 1px solid var(--glass-rule); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
            <span class="text-xs muted" id="detail-page-info">Menampilkan 1–20 dari {{ $totalSalesCode }} anggota</span>
            <div style="display: flex; gap: 8px;">
                <button type="button" class="btn btn--secondary btn--sm" id="detail-prev">Sebelumnya</button>
                <button type="button" class="btn btn--secondary btn--sm" id="detail-next">Berikutnya</button>
            </div>
        </div>
    </section>

    @include('dashboard.partials.new-sale-modal', ['salesPeople' => $salesPeopleList, 'products' => $productsList])
@endsection

@push('scripts')
<script>
    (function () {
        // Animated KPI count-up
        document.querySelectorAll('[data-count]').forEach((el) => {
            const target = parseInt(el.getAttribute('data-count'), 10) || 0;
            let current = 0;
            const step = Math.max(1, Math.ceil(target / 24));
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    el.textContent = target;
                    clearInterval(timer);
                } else {
                    el.textContent = current;
                }
            }, 22);
        });

        // Interactive table filter chips + search + 20/page pagination for 200 members
        const chips = document.querySelectorAll('[data-filter-status]');
        const searchInput = document.getElementById('detail-search');
        const rows = Array.from(document.querySelectorAll('#sales-detail-table tbody tr'));
        const prevBtn = document.getElementById('detail-prev');
        const nextBtn = document.getElementById('detail-next');
        const pageInfo = document.getElementById('detail-page-info');
        const pageSize = 20;
        let activeFilter = 'all';
        let currentPage = 1;

        const renderTable = () => {
            const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
            const matched = rows.filter((tr) => {
                const status = tr.getAttribute('data-status');
                const noSale = tr.getAttribute('data-nosale') === '1';
                const name = tr.getAttribute('data-name') || '';

                const matchStatus = activeFilter === 'all'
                    || (activeFilter === 'nosale' && noSale)
                    || (activeFilter !== 'nosale' && status === activeFilter);
                const matchSearch = q === '' || name.includes(q);
                return matchStatus && matchSearch;
            });

            const total = matched.length;
            const totalPages = Math.max(1, Math.ceil(total / pageSize));
            if (currentPage > totalPages) currentPage = totalPages;

            const startIdx = (currentPage - 1) * pageSize;
            const endIdx = startIdx + pageSize;

            rows.forEach((tr) => { tr.style.display = 'none'; });
            matched.slice(startIdx, endIdx).forEach((tr) => { tr.style.display = ''; });

            if (pageInfo) {
                pageInfo.textContent = total === 0
                    ? 'Tidak ada anggota yang cocok'
                    : `Menampilkan ${startIdx + 1}–${Math.min(endIdx, total)} dari ${total} anggota (Hal. ${currentPage}/${totalPages})`;
            }
            if (prevBtn) prevBtn.disabled = currentPage <= 1;
            if (nextBtn) nextBtn.disabled = currentPage >= totalPages;
        };

        chips.forEach((chip) => {
            chip.addEventListener('click', () => {
                chips.forEach((c) => c.classList.remove('is-active'));
                chip.classList.add('is-active');
                activeFilter = chip.getAttribute('data-filter-status');
                currentPage = 1;
                renderTable();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                currentPage = 1;
                renderTable();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                if (currentPage > 1) { currentPage--; renderTable(); }
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                currentPage++;
                renderTable();
            });
        }

        renderTable();
    })();
</script>
@endpush
