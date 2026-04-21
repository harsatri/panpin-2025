@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')
<style>
    .page-header {
        font-size: 1.75rem;
        font-weight: 700;
        color: #000000;
        margin-bottom: 1.5rem;
    }
    .card {
        background: #fff;
        border-radius: 1rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 2rem;
        margin: auto;
    }
    .form-group {
        margin-bottom: 1rem;
    }
    .form-row {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #1A2A40;
    }
    .form-input, .form-select, .form-textarea {
        width: 100%;
        border: 1px solid #ddd;
        border-radius: 0.5rem;
        padding: 0.75rem;
        font-size: 0.95rem;
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus {
        border-color: #5DA7DB;
        outline: none;
        box-shadow: 0 0 0 3px rgba(79,138,139,0.1);
    }
    .btn {
        padding: 0.75rem 1.25rem;
        border-radius: 0.5rem;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .btn-primary {
        background: #5DA7DB;
        color: white;
    }
    .btn-primary:hover {
        background: #a3cdebff;
    }
    .btn-secondary {
        background: #dc2626;
        color: white;
    }
    .btn-secondary:hover {
        background: rgba(234, 125, 125, 1);
    }

    /* Info Box */
    .info-box {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        border-left: 4px solid #3b82f6;
        padding: 1.5rem;
        border-radius: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .info-title {
        font-weight: 700;
        color: #1e40af;
        margin-bottom: 0.75rem;
        font-size: 1.1rem;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }

    .info-label {
        color: #1e40af;
        font-weight: 600;
    }

    .info-value {
        color: #1f2937;
        font-weight: 500;
    }

    /* Items Section */
    .items-section {
        background: #f9fafb;
        border-radius: 0.75rem;
        padding: 1.5rem;
        margin: 1.5rem 0;
    }

    .item-card {
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1.5rem;
        margin-bottom: 1rem;
    }

    .item-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e5e7eb;
    }

    .item-title {
        font-weight: 700;
        font-size: 1.1rem;
        color: #1f2937;
    }

    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
    }

    .status-badge.proses {
        background: #fef3c7;
        color: #92400e;
    }

    .status-badge.ready {
        background: #dbeafe;
        color: #1e40af;
    }

    .status-badge.done {
        background: #d1fae5;
        color: #065f46;
    }

    .item-detail {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .detail-label {
        font-size: 0.75rem;
        color: #6b7280;
        font-weight: 600;
        text-transform: uppercase;
    }

    .detail-value {
        font-size: 0.95rem;
        color: #1f2937;
        font-weight: 500;
    }

    h3 {
        font-weight: 600;
        font-size: 1.1rem;
        margin: 1.5rem 0 1rem;
        color: #000000;
        border-bottom: 2px solid #e5e7eb;
        padding-bottom: 0.5rem;
    }
</style>

<h1 class="page-header">Edit Transaksi - {{ $transaction->id_transaksi }}</h1>

<div class="card">
    <!-- Info Box -->
    <div class="info-box">
        <div class="info-title">📋 Informasi Transaksi</div>
        <div class="info-row">
            <span class="info-label">Pelanggan:</span>
            <span class="info-value">{{ $transaction->nama_pelanggan }} ({{ $transaction->nomor_whatsapp }})</span>
        </div>
        <div class="info-row">
            <span class="info-label">Total Harga:</span>
            <span class="info-value">Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Tanggal:</span>
            <span class="info-value">{{ $transaction->tanggal_transaksi->format('d/m/Y H:i') }}</span>
        </div>
    </div>

    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
        @csrf
        @method('PUT')

        @if($transaction->items->count() > 0)
            {{-- MULTI-ITEM TRANSACTION --}}
            <h3>📦 Daftar Item ({{ $transaction->items->count() }} item)</h3>
            
            <div class="items-section">
                @foreach($transaction->items as $index => $item)
                    <div class="item-card">
                        <div class="item-header">
                            <span class="item-title">{{ $index + 1 }}. {{ $item->nama_barang }}</span>
                            <span class="status-badge {{ strtolower($item->status_item) }}">
                                {{ ucfirst($item->status_item) }}
                            </span>
                        </div>

                        <div class="item-detail">
                            <div class="detail-item">
                                <span class="detail-label">Layanan</span>
                                <span class="detail-value">{{ $item->jenis_layanan }}</span>
                            </div>
                            
                            @if($item->warna)
                            <div class="detail-item">
                                <span class="detail-label">Warna</span>
                                <span class="detail-value">{{ $item->warna }}</span>
                            </div>
                            @endif

                            <div class="detail-item">
                                <span class="detail-label">Qty</span>
                                <span class="detail-value">{{ $item->qty }} pcs</span>
                            </div>

                            <div class="detail-item">
                                <span class="detail-label">Subtotal</span>
                                <span class="detail-value">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        @if($item->catatan_item)
                        <div style="background: #fef3c7; padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                            <span style="font-size: 0.75rem; font-weight: 600; color: #92400e;">Catatan:</span>
                            <span style="color: #78350f; font-size: 0.875rem;">{{ $item->catatan_item }}</span>
                        </div>
                        @endif

                        <div class="form-group">
                            <label class="form-label">Update Status Item *</label>
                            <select name="item_status[{{ $item->id }}]" class="form-select">
                                <option value="proses" {{ $item->status_item === 'proses' ? 'selected' : '' }}>⏱️ Proses</option>
                                <option value="ready" {{ $item->status_item === 'ready' ? 'selected' : '' }}>✅ Ready</option>
                                <option value="done" {{ $item->status_item === 'done' ? 'selected' : '' }}>🎉 Done (Diambil)</option>
                            </select>
                        </div>
                    </div>
                @endforeach
            </div>

        @else
            {{-- SINGLE-ITEM TRANSACTION (Legacy) --}}
            <div style="background: #f9fafb; padding: 1.5rem; border-radius: 0.75rem; margin-bottom: 1.5rem;">
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                    <div>
                        <span class="detail-label">Item</span>
                        <span class="detail-value">{{ $transaction->item }}</span>
                    </div>
                    <div>
                        <span class="detail-label">Layanan</span>
                        <span class="detail-value">{{ $transaction->nama_layanan }}</span>
                    </div>
                    @if($transaction->warna)
                    <div>
                        <span class="detail-label">Warna</span>
                        <span class="detail-value">{{ $transaction->warna }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Status Pekerjaan *</label>
                <select name="status_pekerjaan" class="form-select" required>
                    <option value="proses" {{ old('status_pekerjaan', $transaction->status_pekerjaan) === 'proses' ? 'selected' : '' }}>⏱️ Proses</option>
                    <option value="ready" {{ old('status_pekerjaan', $transaction->status_pekerjaan) === 'ready' ? 'selected' : '' }}>✅ Ready</option>
                    <option value="done" {{ old('status_pekerjaan', $transaction->status_pekerjaan) === 'done' ? 'selected' : '' }}>🎉 Done</option>
                    <option value="diambil" {{ old('status_pekerjaan', $transaction->status_pekerjaan) === 'diambil' ? 'selected' : '' }}>📦 Diambil</option>
                </select>
            </div>
        @endif

        <h3>💳 Data Pembayaran</h3>
        <div class="form-row">
            <div class="form-group" style="flex:1;">
                <label class="form-label">Status Pembayaran *</label>
                <select name="status_pembayaran" class="form-select" required>
                    <option value="lunas" {{ old('status_pembayaran', $transaction->status_pembayaran) === 'lunas' ? 'selected' : '' }}>✅ Lunas</option>
                    <option value="dp_50" {{ old('status_pembayaran', $transaction->status_pembayaran) === 'dp_50' ? 'selected' : '' }}>💰 DP 50%</option>
                    <option value="dp_30" {{ old('status_pembayaran', $transaction->status_pembayaran) === 'dp_30' ? 'selected' : '' }}>💰 DP 30%</option>
                    <option value="belum_bayar" {{ old('status_pembayaran', $transaction->status_pembayaran) === 'belum_bayar' ? 'selected' : '' }}>⏳ Belum Bayar</option>
                    <option value="bayar_saat_ambil" {{ old('status_pembayaran', $transaction->status_pembayaran) === 'bayar_saat_ambil' ? 'selected' : '' }}>📦 Bayar Saat Ambil</option>
                </select>
            </div>

            <div class="form-group" style="flex:1;">
                <label class="form-label">Jumlah Dibayar *</label>
                <input
                    type="number"
                    name="jumlah_dibayar"
                    class="form-input"
                    value="{{ old('jumlah_dibayar', $transaction->jumlah_dibayar) }}"
                    min="0"
                    required
                >
                <p style="font-size: 0.75rem; color: #6b7280; margin-top: 0.5rem;">
                    💵 Sisa: <strong style="color: #dc2626;">Rp {{ number_format($transaction->sisa_pembayaran, 0, ',', '.') }}</strong>
                </p>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Catatan Khusus</label>
            <textarea name="catatan_khusus" class="form-textarea" rows="3" placeholder="Tambahkan catatan jika diperlukan">{{ old('catatan_khusus', $transaction->catatan_khusus) }}</textarea>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary">❌ Batal</a>
            <button type="submit" class="btn btn-primary">💾 Update Transaksi</button>
        </div>
    </form>
</div>
@endsection