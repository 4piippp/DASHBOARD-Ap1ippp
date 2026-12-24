@extends('layouts.app')

@section('title', 'Manajemen')
@section('page-title', 'Manajemen Produk & Target')

@section('topbar-actions')
    <button type="button" class="btn btn--primary" data-open-modal="new-product-modal">Tambah produk</button>
@endsection

@section('content')
    <section class="panel-grid" aria-label="Manajemen katalog dan target">
        <div class="well">
            <div class="well__head">
                <div>
                    <h2 class="well__title">Katalog produk komersial</h2>
                    <span class="well__sub">Harga jual, HPP, dan stok lisensi/unit</span>
                </div>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Produk &amp; kategori</th>
                            <th class="is-num">Harga jual</th>
                            <th class="is-num">Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $prod)
                            <tr>
                                <td class="num" style="color: var(--color-accent);">{{ $prod->sku }}</td>
                                <td>
                                    <div style="color: var(--color-ink); font-weight: 500;">{{ $prod->name }}</div>
                                    <div class="text-xs muted">{{ $prod->category }}</div>
                                </td>
                                <td class="is-num">Rp {{ number_format($prod->unit_price, 0, ',', '.') }}</td>
                                <td class="is-num">{{ $prod->stock }}</td>
                                <td>
                                    <span class="status-tag status-tag--{{ $prod->status }}">
                                        {{ $prod->status === 'low_stock' ? 'Stok menipis' : 'Aktif' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="well">
            <div class="well__head">
                <div>
                    <h2 class="well__title">Target omset bulanan</h2>
                    <span class="well__sub">Sesuaikan kuota komersial per bulan</span>
                </div>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th>Target omset (Rp)</th>
                            <th>Order</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($targets as $tgt)
                            <tr>
                                <td class="num" style="color: var(--color-ink);">{{ $tgt->year_month }}</td>
                                <td colspan="3">
                                    <form method="POST" action="{{ route('management.targets.update', $tgt) }}" style="display: flex; gap: var(--space-xs); align-items: center;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="target_revenue" value="{{ $tgt->target_revenue }}" min="1000000" class="input" style="min-height: 32px; max-width: 170px;" aria-label="Target omset {{ $tgt->year_month }}">
                                        <input type="number" name="target_orders" value="{{ $tgt->target_orders }}" min="1" class="input" style="min-height: 32px; max-width: 76px;" aria-label="Target order {{ $tgt->year_month }}">
                                        <button type="submit" class="btn btn--secondary btn--sm">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <div class="modal-backdrop" id="new-product-modal" role="dialog" aria-modal="true" aria-labelledby="new-prod-title">
        <div class="modal-dialog">
            <div class="modal-dialog__head">
                <h3 id="new-prod-title">Tambah produk komersial</h3>
                <button type="button" class="btn btn--ghost btn--sm" data-close-modal="new-product-modal">Tutup</button>
            </div>
            <form method="POST" action="{{ route('management.products.store') }}" class="modal-dialog__body">
                @csrf
                <div class="form-grid-2">
                    <div class="field">
                        <label for="prod_sku" class="field__label">Kode SKU</label>
                        <input id="prod_sku" name="sku" type="text" class="input" required placeholder="FLR-RMN-09">
                    </div>
                    <div class="field">
                        <label for="prod_cat" class="field__label">Kategori</label>
                        <select id="prod_cat" name="category" class="select" required>
                            <option value="Flooring">Flooring</option>
                            <option value="Plumbing">Plumbing</option>
                            <option value="Bathroom">Bathroom</option>
                            <option value="Doorway">Doorway</option>
                            <option value="Kitchen">Kitchen</option>
                            <option value="Hardware & Sanitary">Hardware &amp; Sanitary</option>
                            <option value="Appliances">Appliances</option>
                        </select>
                    </div>
                </div>
                <div class="field">
                    <label for="prod_name" class="field__label">Nama produk</label>
                    <input id="prod_name" name="name" type="text" class="input" required placeholder="TOTO Eco Washer / RomanGranit 60x60">
                </div>
                <div class="form-grid-2">
                    <div class="field">
                        <label for="prod_price" class="field__label">Harga jual (Rp)</label>
                        <input id="prod_price" name="unit_price" type="number" min="10000" value="25000000" class="input" required>
                    </div>
                    <div class="field">
                        <label for="prod_cost" class="field__label">Harga pokok / HPP (Rp)</label>
                        <input id="prod_cost" name="cost_price" type="number" min="5000" value="10000000" class="input" required>
                    </div>
                </div>
                <div class="field">
                    <label for="prod_stock" class="field__label">Stok awal</label>
                    <input id="prod_stock" name="stock" type="number" min="0" value="50" class="input" required>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: var(--space-sm);">
                    <button type="button" class="btn btn--secondary" data-close-modal="new-product-modal">Batal</button>
                    <button type="submit" class="btn btn--primary">Simpan produk</button>
                </div>
            </form>
        </div>
    </div>
@endsection
