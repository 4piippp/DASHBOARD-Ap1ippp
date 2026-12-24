@extends('layouts.app')

@section('title', 'Penjualan')
@section('page-title', 'Ledger Penjualan')

@section('topbar-actions')
    <a href="{{ route('sales.export') }}" class="btn btn--secondary">Ekspor CSV</a>
    <button type="button" class="btn btn--primary" data-open-modal="new-sale-modal">Catat penjualan</button>
@endsection

@section('content')
    <form method="GET" action="{{ route('sales.index') }}" class="filter-bar">
        <div class="field">
            <label for="search" class="field__label">Cari invoice atau perusahaan</label>
            <input id="search" name="search" type="text" class="input" value="{{ $search }}" placeholder="Contoh: INV-2026 atau Nusantara">
        </div>

        <div class="field">
            <label for="status" class="field__label">Status</label>
            <select id="status" name="status" class="select">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua status</option>
                <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="processing" {{ $status === 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        <div class="field">
            <label for="channel" class="field__label">Saluran</label>
            <select id="channel" name="channel" class="select">
                <option value="all" {{ $channel === 'all' ? 'selected' : '' }}>Semua saluran</option>
                <option value="Walk-in Retail" {{ $channel === 'Walk-in Retail' ? 'selected' : '' }}>Walk-in Retail</option>
                <option value="Kontraktor & Proyek" {{ $channel === 'Kontraktor & Proyek' ? 'selected' : '' }}>Kontraktor &amp; Proyek</option>
                <option value="Member Pro" {{ $channel === 'Member Pro' ? 'selected' : '' }}>Member Pro</option>
                <option value="Omnichannel" {{ $channel === 'Omnichannel' ? 'selected' : '' }}>Omnichannel</option>
            </select>
        </div>

        <div class="field">
            <label for="sales_person_id" class="field__label">Sales person</label>
            <select id="sales_person_id" name="sales_person_id" class="select">
                <option value="all" {{ $salesPersonId === 'all' ? 'selected' : '' }}>Semua sales</option>
                @foreach ($salesPeople as $sp)
                    <option value="{{ $sp->id }}" {{ (string) $salesPersonId === (string) $sp->id ? 'selected' : '' }}>{{ $sp->name }}</option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; gap: var(--space-xs);">
            <button type="submit" class="btn btn--primary">Terapkan</button>
            <a href="{{ route('sales.index') }}" class="btn btn--secondary">Reset</a>
        </div>
    </form>

    <div class="well">
        <div class="well__head">
            <div>
                <h2 class="well__title">Daftar transaksi ({{ number_format($totalFilteredCount, 0, ',', '.') }} order)</h2>
                <span class="well__sub">Total omset terfilter: Rp {{ number_format($totalFilteredOmset, 0, ',', '.') }}</span>
            </div>
        </div>

        @if ($sales->count() > 0)
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Tanggal</th>
                            <th>Perusahaan &amp; PIC</th>
                            <th>Produk</th>
                            <th>Sales person</th>
                            <th>Saluran</th>
                            <th class="is-num">Qty</th>
                            <th class="is-num">Omset</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sales as $sale)
                            <tr>
                                <td class="num" style="color: var(--color-ink);">{{ $sale->invoice_no }}</td>
                                <td class="num text-xs">{{ $sale->sold_at->format('d M Y') }}</td>
                                <td>
                                    <div style="color: var(--color-ink); font-weight: 500;">{{ $sale->customer_company }}</div>
                                    <div class="text-xs muted">{{ $sale->customer_name }}</div>
                                </td>
                                <td>{{ $sale->product?->name }}</td>
                                <td>{{ $sale->salesPerson?->name }}</td>
                                <td>{{ $sale->channel }}</td>
                                <td class="is-num">{{ $sale->quantity }}</td>
                                <td class="is-num" style="color: var(--color-ink);">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('sales.status', $sale) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="select" style="min-height: 32px; padding: var(--space-3xs) var(--space-xs); width: auto;" onchange="this.form.submit()" aria-label="Ubah status {{ $sale->invoice_no }}">
                                            @foreach (['paid', 'processing', 'pending', 'cancelled'] as $st)
                                                <option value="{{ $st }}" {{ $sale->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($sales->hasPages())
                <div style="padding: var(--space-md); border-top: var(--rule-hair) solid var(--color-rule); display: flex; justify-content: space-between; align-items: center;">
                    <span class="text-xs muted">Halaman {{ $sales->currentPage() }} dari {{ $sales->lastPage() }}</span>
                    <div style="display: flex; gap: var(--space-xs);">
                        @if ($sales->onFirstPage())
                            <span class="btn btn--secondary btn--sm" aria-disabled="true" style="opacity: 0.45;">Sebelumnya</span>
                        @else
                            <a href="{{ $sales->previousPageUrl() }}" class="btn btn--secondary btn--sm">Sebelumnya</a>
                        @endif

                        @if ($sales->hasMorePages())
                            <a href="{{ $sales->nextPageUrl() }}" class="btn btn--secondary btn--sm">Berikutnya</a>
                        @else
                            <span class="btn btn--secondary btn--sm" aria-disabled="true" style="opacity: 0.45;">Berikutnya</span>
                        @endif
                    </div>
                </div>
            @endif
        @else
            <div class="empty-state">
                <p>Tidak ada transaksi yang cocok dengan filter pencarian Anda.</p>
                <a href="{{ route('sales.index') }}" class="btn btn--secondary">Tampilkan semua transaksi</a>
            </div>
        @endif
    </div>

    @include('dashboard.partials.new-sale-modal', ['salesPeople' => $salesPeople, 'products' => $products])
@endsection
