<div class="modal-backdrop" id="new-sale-modal" role="dialog" aria-modal="true" aria-labelledby="new-sale-title">
    <div class="modal-dialog">
        <div class="modal-dialog__head">
            <h3 id="new-sale-title">Catat penjualan baru</h3>
            <button type="button" class="btn btn--ghost btn--sm" data-close-modal="new-sale-modal">Tutup</button>
        </div>
        <form method="POST" action="{{ route('sales.store') }}" class="modal-dialog__body">
            @csrf
            <div class="form-grid-2">
                <div class="field">
                    <label for="customer_company" class="field__label">Nama perusahaan</label>
                    <input id="customer_company" name="customer_company" type="text" class="input" required placeholder="PT Contoh Sejahtera">
                </div>
                <div class="field">
                    <label for="customer_name" class="field__label">Nama PIC</label>
                    <input id="customer_name" name="customer_name" type="text" class="input" required placeholder="Budi Santoso">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="field">
                    <label for="sales_person_id_modal" class="field__label">Sales person</label>
                    <select id="sales_person_id_modal" name="sales_person_id" class="select" required>
                        @foreach ($salesPeople as $sp)
                            <option value="{{ $sp->id }}">{{ $sp->name }} ({{ $sp->region }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="product_id_modal" class="field__label">Produk</label>
                    <select id="product_id_modal" name="product_id" class="select" required>
                        @foreach ($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }} — Rp {{ number_format($prod->unit_price / 1000000, 1, ',', '.') }} jt</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="field">
                    <label for="quantity" class="field__label">Jumlah (Qty)</label>
                    <input id="quantity" name="quantity" type="number" min="1" value="1" class="input" required>
                </div>
                <div class="field">
                    <label for="discount_amount" class="field__label">Diskon (Rp)</label>
                    <input id="discount_amount" name="discount_amount" type="number" min="0" value="0" class="input">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="field">
                    <label for="channel_modal" class="field__label">Saluran</label>
                    <select id="channel_modal" name="channel" class="select" required>
                        <option value="Walk-in Retail">Walk-in Retail</option>
                        <option value="Kontraktor & Proyek">Kontraktor &amp; Proyek</option>
                        <option value="Member Pro">Member Pro</option>
                        <option value="Omnichannel">Omnichannel</option>
                    </select>
                </div>
                <div class="field">
                    <label for="status_modal" class="field__label">Status pembayaran</label>
                    <select id="status_modal" name="status" class="select" required>
                        <option value="paid">Paid</option>
                        <option value="processing">Processing</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>
            </div>

            <div class="field">
                <label for="notes" class="field__label">Catatan (opsional)</label>
                <input id="notes" name="notes" type="text" class="input" placeholder="Pengiriman proyek atau retail toko">
            </div>

            <div style="display: flex; justify-content: flex-end; gap: var(--space-sm); padding-top: var(--space-xs);">
                <button type="button" class="btn btn--secondary" data-close-modal="new-sale-modal">Batal</button>
                <button type="submit" class="btn btn--primary">Simpan transaksi</button>
            </div>
        </form>
    </div>
</div>
