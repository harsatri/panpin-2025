@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')
<style>
    .form-section {
        background: white;
        border-radius: 1rem;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: bold;
        color: #1f2937;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e5e7eb;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-label {
        font-weight: 600;
        color: #374151;
        font-size: 0.875rem;
    }

    .form-input, .form-select, .form-textarea {
        padding: 0.75rem;
        border: 1.5px solid #e5e7eb;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }

    .form-input:focus, .form-select:focus, .form-textarea:focus {
        outline: none;
        border-color: #5DA7DB;
        box-shadow: 0 0 0 3px rgba(93, 167, 219, 0.1);
    }

    /* Items Section */
    .items-container {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .item-card {
        background: #f9fafb;
        border: 1.5px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1.5rem;
        position: relative;
    }

    .item-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .item-number {
        font-weight: bold;
        color: #5DA7DB;
        font-size: 1rem;
    }

    .btn-remove-item {
        background: #fee2e2;
        color: #dc2626;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.75rem;
        transition: all 0.3s ease;
    }

    .btn-remove-item:hover {
        background: #fecaca;
        transform: scale(1.05);
    }

    .btn-add-item {
        background: linear-gradient(135deg, #5DA7DB 100%);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        cursor: pointer;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 1rem;
        transition: all 0.3s ease;
        width: 100%;
        justify-content: center;
    }

    .btn-add-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(93, 167, 219, 0.3);
    }

    /* Summary Box */
    .summary-box {
        background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 0.75rem;
        margin-top: 1rem;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
        font-size: 1rem;
    }

    .summary-row.total {
        font-size: 1.5rem;
        font-weight: 800;
        padding-top: 0.75rem;
        border-top: 2px solid rgba(255,255,255,0.2);
        margin-top: 0.75rem;
    }

    /* Payment Info */
    .payment-info {
        background: #dbeafe;
        border: 2px solid #3b82f6;
        border-radius: 0.75rem;
        padding: 1rem;
        margin-top: 1rem;
        display: none;
    }

    .payment-info.show {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .payment-item {
        text-align: center;
    }

    .payment-label {
        font-size: 0.75rem;
        color: #1e40af;
        font-weight: 600;
        text-transform: uppercase;
    }

    .payment-value {
        font-size: 1.25rem;
        font-weight: 800;
        color: #1e40af;
        margin-top: 0.25rem;
    }

    .payment-value.sisa {
        color: #dc2626;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn-submit {
        flex: 1;
        background: linear-gradient(135deg, #5DA7DB 100%);
        color: white;
        border: none;
        padding: 1rem;
        border-radius: 0.75rem;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(93, 167, 219, 0.4);
    }

    .btn-cancel {
        flex: 1;
        background: white;
        color: #6b7280;
        border: 2px solid #e5e7eb;
        padding: 1rem;
        border-radius: 0.75rem;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .payment-info.show {
            grid-template-columns: 1fr;
        }
    }

    .page-header {
        font-size: 1rem;
        font-weight: 00;
        background: linear-gradient(135deg, #000000 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
</style>

<div class="page-header">
    <h1>Tambah Transaksi Baru</h1>
</div>

<form action="{{ route('transactions.store') }}" method="POST" id="transactionForm">
    @csrf

    <!-- Hidden inputs untuk tanggal & waktu (auto-fill) -->
    <input type="hidden" name="tanggal_transaksi" id="tanggalTransaksi" value="{{ date('Y-m-d') }}">
    <input type="hidden" name="waktu_transaksi" id="waktuTransaksi" value="{{ date('H:i:s') }}">

    {{-- Info Pelanggan --}}
    <div class="form-section">
        <div class="section-title">📋 Informasi Pelanggan</div>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Nama Pelanggan *</label>
                <input type="text" name="nama_pelanggan" class="form-input" required value="{{ old('nama_pelanggan') }}">
            </div>

            <div class="form-group">
                <label class="form-label">Nomor WhatsApp *</label>
                <input type="text" name="nomor_whatsapp" class="form-input" required value="{{ old('nomor_whatsapp') }}" placeholder="081234567890">
            </div>
        </div>
    </div>

    {{-- Items Section --}}
    <div class="form-section">
        <div class="section-title">📦 Daftar Barang</div>
        
        <div class="items-container" id="itemsContainer">
            {{-- Item 1 (Default) --}}
            <div class="item-card" data-item-index="0">
                <div class="item-header">
                    <span class="item-number">Item #1</span>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Nama Barang *</label>
                        <input type="text" name="items[0][item]" class="form-input" required placeholder="Contoh: Sepatu Nike Air Max">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Warna</label>
                        <input type="text" name="items[0][warna]" class="form-input" placeholder="Contoh: Hitam">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jenis Layanan *</label>
                        <select name="items[0][id_service]" class="form-select layanan-select" required data-index="0">
                            <option value="">Pilih Layanan</option>
                            @foreach($service as $s)
                                <option value="{{ $s->id }}" data-harga="{{ $s->harga }}">
                                    {{ $s->nama_layanan }} - Rp {{ number_format($s->harga, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Qty *</label>
                        <input type="number" name="items[0][jumlah_item]" class="form-input qty-input" value="1" min="1" required data-index="0">
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label">Catatan Item</label>
                        <textarea name="items[0][catatan_khusus]" class="form-textarea" rows="2" placeholder="Contoh: Noda kopi di bagian depan"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <button type="button" class="btn-add-item" onclick="addItem()">
            <span>➕</span> Tambah Item
        </button>

        <div class="summary-box">
            <div class="summary-row">
                <span>Subtotal:</span>
                <span id="subtotalDisplay">Rp 0</span>
            </div>
            <div class="summary-row">
                <span>Diskon:</span>
                <span id="diskonDisplay">Rp 0</span>
            </div>
            <div class="summary-row total">
                <span>TOTAL:</span>
                <span id="totalDisplay">Rp 0</span>
            </div>
        </div>
    </div>

    {{-- Diskon & Catatan --}}
    <div class="form-section">
        <div class="section-title">💰 Diskon & Catatan</div>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Diskon (Opsional)</label>
                <input type="number" name="diskon" id="diskonInput" class="form-input" value="0" min="0" placeholder="0">
            </div>
            <div class="form-group">
                <label class="form-label">Catatan Transaksi</label>
                <input type="text" name="catatan_transaksi" class="form-input" placeholder="Catatan tambahan (opsional)">
            </div>
        </div>
    </div>

    {{-- Info Pembayaran --}}
    <div class="form-section">
        <div class="section-title">💳 Informasi Pembayaran</div>
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Metode Pembayaran *</label>
                <select name="metode_pembayaran" class="form-select" required>
                    <option value="tunai">💵 Tunai</option>
                    <option value="transfer">🏦 Transfer</option>
                    <option value="qris">📱 QRIS</option>
                    <option value="e-wallet">💳 E-Wallet</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Status Pembayaran *</label>
                <select name="status_pembayaran" id="statusPembayaran" class="form-select" required>
                    <option value="lunas">✅ Lunas</option>
                    <option value="dp_50">💰 DP 50%</option>
                    <option value="dp_30">💰 DP 30%</option>
                    <option value="bayar_saat_ambil">📦 Bayar Saat Ambil</option>
                </select>
            </div>
        </div>

        <!-- Payment Info Box -->
        <div id="paymentInfo" class="payment-info">
            <div class="payment-item">
                <div class="payment-label">Jumlah Dibayar</div>
                <div class="payment-value" id="displayJumlahDibayar">Rp 0</div>
            </div>
            <div class="payment-item">
                <div class="payment-label">Sisa Pembayaran</div>
                <div class="payment-value sisa" id="displaySisaPembayaran">Rp 0</div>
            </div>
        </div>

        <!-- Hidden input untuk jumlah_dibayar -->
        <input type="hidden" name="jumlah_dibayar" id="hiddenJumlahDibayar" value="0">
    </div>

    <div class="form-actions">
        <a href="{{ route('transactions.index') }}" class="btn-cancel">❌ Batal</a>
        <button type="submit" class="btn-submit">💾 Simpan Transaksi</button>
    </div>
</form>

<script>
let itemCount = 1;
const services = @json($service);

// Auto-update datetime sebelum submit
document.getElementById('transactionForm').addEventListener('submit', function() {
    const now = new Date();
    document.getElementById('tanggalTransaksi').value = now.toISOString().split('T')[0];
    document.getElementById('waktuTransaksi').value = now.toTimeString().split(' ')[0];
});

// Auto-fill harga saat pilih layanan
document.addEventListener('change', (e) => {
    if (e.target.classList.contains('layanan-select')) {
        calculateTotal();
    }

    if (e.target.id === 'statusPembayaran') {
        updatePaymentInfo();
    }
});

// Hitung total saat qty berubah
document.addEventListener('input', (e) => {
    if (e.target.classList.contains('qty-input')) {
        calculateTotal();
    }

    if (e.target.id === 'diskonInput') {
        calculateTotal();
    }
});

// Tambah item baru
function addItem() {
    const container = document.getElementById('itemsContainer');
    const newItem = `
        <div class="item-card" data-item-index="${itemCount}">
            <div class="item-header">
                <span class="item-number">Item #${itemCount + 1}</span>
                <button type="button" class="btn-remove-item" onclick="removeItem(this)">
                    🗑️ Hapus
                </button>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nama Barang *</label>
                    <input type="text" name="items[${itemCount}][item]" class="form-input" required placeholder="Contoh: Tas Kulit">
                </div>

                <div class="form-group">
                    <label class="form-label">Warna</label>
                    <input type="text" name="items[${itemCount}][warna]" class="form-input" placeholder="Contoh: Coklat">
                </div>

                <div class="form-group">
                    <label class="form-label">Jenis Layanan *</label>
                    <select name="items[${itemCount}][id_service]" class="form-select layanan-select" required data-index="${itemCount}">
                        <option value="">Pilih Layanan</option>
                        ${services.map(s => `
                            <option value="${s.id}" data-harga="${s.harga}">
                                ${s.nama_layanan} - Rp ${new Intl.NumberFormat('id-ID').format(s.harga)}
                            </option>
                        `).join('')}
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Qty *</label>
                    <input type="number" name="items[${itemCount}][jumlah_item]" class="form-input qty-input" value="1" min="1" required data-index="${itemCount}">
                </div>

                <div class="form-group full-width">
                    <label class="form-label">Catatan Item</label>
                    <textarea name="items[${itemCount}][catatan_khusus]" class="form-textarea" rows="2"></textarea>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', newItem);
    itemCount++;
}

// Hapus item
function removeItem(button) {
    const itemCard = button.closest('.item-card');
    itemCard.remove();
    calculateTotal();
    updateItemNumbers();
}

// Update nomor item setelah hapus
function updateItemNumbers() {
    const items = document.querySelectorAll('.item-card');
    items.forEach((item, index) => {
        item.querySelector('.item-number').textContent = `Item #${index + 1}`;
    });
}

// Hitung total
function calculateTotal() {
    let subtotal = 0;
    const items = document.querySelectorAll('.item-card');
    
    items.forEach(item => {
        const selectEl = item.querySelector('.layanan-select');
        const qtyEl = item.querySelector('.qty-input');
        
        if (selectEl && qtyEl) {
            const selectedOption = selectEl.options[selectEl.selectedIndex];
            const harga = parseFloat(selectedOption.dataset.harga) || 0;
            const qty = parseInt(qtyEl.value) || 0;
            subtotal += harga * qty;
        }
    });

    const diskon = parseFloat(document.getElementById('diskonInput').value) || 0;
    const total = subtotal - diskon;

    document.getElementById('subtotalDisplay').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}`;
    document.getElementById('diskonDisplay').textContent = `- Rp ${new Intl.NumberFormat('id-ID').format(diskon)}`;
    document.getElementById('totalDisplay').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(total)}`;

    updatePaymentInfo(total);
}

// Update payment info
function updatePaymentInfo(total = null) {
    const status = document.getElementById('statusPembayaran').value;
    const paymentInfo = document.getElementById('paymentInfo');

    if (total === null) {
        const totalText = document.getElementById('totalDisplay').textContent;
        total = parseFloat(totalText.replace(/[^0-9]/g, '')) || 0;
    }

    if (!status || total === 0) {
        paymentInfo.classList.remove('show');
        return;
    }

    paymentInfo.classList.add('show');

    let jumlahDibayar = 0;
    let sisaPembayaran = 0;

    switch (status) {
        case 'lunas':
            jumlahDibayar = total;
            sisaPembayaran = 0;
            break;
        case 'dp_50':
            jumlahDibayar = total * 0.5;
            sisaPembayaran = total * 0.5;
            break;
        case 'dp_30':
            jumlahDibayar = total * 0.3;
            sisaPembayaran = total * 0.7;
            break;
        case 'belum_bayar':
        case 'bayar_saat_ambil':
            jumlahDibayar = 0;
            sisaPembayaran = total;
            break;
    }

    document.getElementById('displayJumlahDibayar').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(jumlahDibayar)}`;
    document.getElementById('displaySisaPembayaran').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(sisaPembayaran)}`;
    document.getElementById('hiddenJumlahDibayar').value = jumlahDibayar;
}
</script>

@endsection