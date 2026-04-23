@extends('layouts.app')

@section('title', 'Laporan Keuangan - Panpin Shoe Treatment')

@section('content')
<style>
    /* Animasi umum */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideInDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .finance-container {
        animation: fadeIn 0.6s ease-out both;
    }

    /* Header */
    .page-header-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        animation: slideInDown 0.6s ease-out both;
    }

    .page-title {
        font-size: 2rem;
        font-weight: 800;
        background: linear-gradient(135deg, #000000 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    /* Filter */
    .filter-section {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        animation: fadeIn 0.6s ease-out 0.2s both;
    }

    .filter-form {
        display: flex;
        gap: 1rem;
        align-items: end;
        flex-wrap: wrap;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .filter-label {
        font-size: 0.875rem;
        font-weight: 700;
        color: #1f2937;
    }

    .filter-select, .filter-input {
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
        border: 1.5px solid #e5e7eb;
        background: #f9fafb;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .filter-select {
        cursor: pointer;
        min-width: 150px;
    }

    .filter-input {
        min-width: 200px;
    }

    .filter-select:focus, .filter-input:focus {
        border-color: #5DA7DB;
        background: white;
        box-shadow: 0 0 0 3px rgba(79, 138, 139, 0.1);
        outline: none;
    }

    .btn-filter {
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #5DA7DB 100%);
        color: white;
        border: none;
        border-radius: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px #a3cdebff;
    }

    .custom-date-range {
        display: none;
        gap: 1rem;
        align-items: end;
    }

    .custom-date-range.show {
        display: flex;
    }

    /* Search Box */
    .search-section {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        padding: 1rem 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .search-box {
        display: flex;
        gap: 0.75rem;
        align-items: center;
    }

    .search-input {
        flex: 1;
        padding: 0.75rem 1rem;
        border: 1.5px solid #e5e7eb;
        border-radius: 0.75rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        border-color: #a3cdebff;
        box-shadow: 0 0 0 3px rgba(79, 138, 139, 0.1);
        outline: none;
    }

    .btn-search {
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #5DA7DB 100%);
        color: white;
        border: none;
        border-radius: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .btn-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px #a3cdebff;
    }

    /* Statistik */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px #a3cdebff;
    }

    .stat-title {
        color: #6b7280;
        font-size: 0.875rem;
        text-transform: uppercase;
        margin-bottom: 0.25rem;
        font-weight: 600;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 800;
    }

    .stat-subtitle {
        font-size: 0.75rem;
        color: #9ca3af;
        margin-top: 0.5rem;
    }

    /* Detail Section */
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        animation: fadeIn 0.6s ease-out both;
    }

    .card h3 {
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1rem;
        font-size: 1rem;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0.75rem;
        background: #f9fafb;
        border-radius: 0.5rem;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }

    .detail-row span:last-child {
        font-weight: 700;
        color: #1A2A40;
    }

    /* Table */
    .table-container {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: linear-gradient(135deg, #000000 100%);
    }

    thead th {
        color: #ffffff;
        padding: 1rem;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        text-align: left;
        white-space: nowrap;
    }

    tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.3s ease;
    }

    tbody tr:hover {
        background: linear-gradient(135deg, #E6E6E6 100%);
        transform: scale(1.005);
    }

    tbody td {
        padding: 1rem;
        font-size: 0.875rem;
        color: #1f2937;
    }

    .price-cell {
        text-align: right;
        font-weight: 700;
        color: #1A2A40;
        white-space: nowrap;
    }

    /* Status badge */
    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 0.5rem;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
    }

    .status-lunas {
        background: #d1fae5;
        color: #065f46;
    }

    .status-piutang {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-dp {
        background: #fef3c7;
        color: #92400e;
    }

    /* Item list styling */
    .item-count-badge {
        display: inline-block;
        background: #f3f4f6;
        color: #4b5563;
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .item-list {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .item-entry {
        font-size: 0.85rem;
        color: #374151;
        padding: 0.25rem 0;
    }

    .item-entry strong {
        color: #1f2937;
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #6b7280;
        animation: fadeIn 0.6s ease-out;
    }

    .empty-icon {
        font-size: 4rem;
        opacity: 0.5;
        margin-bottom: 1rem;
    }

    .empty-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1f2937;
    }

    @media (max-width: 768px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-group {
            width: 100%;
        }

        .filter-select, .filter-input {
            min-width: 100%;
        }

        .custom-date-range {
            flex-direction: column;
        }

        .search-box {
            flex-direction: column;
        }

        .search-input, .btn-search {
            width: 100%;
        }

        .table-container {
            overflow-x: auto;
        }
    }
</style>

<div class="finance-container">
    <!-- Header -->
    <div class="page-header-section">
        <h1 class="page-title">Laporan Keuangan</h1>
    </div>

    <!-- Filter -->
    <div class="filter-section">
        <form action="{{ route('finances.index') }}" method="GET" class="filter-form" id="filterForm">
            <div class="filter-group">
                <label class="filter-label">Periode</label>
                <select name="periode" class="filter-select" id="periodeSelect" onchange="toggleCustomDate()">
                    <option value="harian" {{ $periode === 'harian' ? 'selected' : '' }}>Hari Ini</option>
                    <option value="mingguan" {{ $periode === 'mingguan' ? 'selected' : '' }}>Minggu Ini</option>
                    <option value="bulanan" {{ $periode === 'bulanan' ? 'selected' : '' }}>Bulan Ini</option>
                    <option value="tahunan" {{ $periode === 'tahunan' ? 'selected' : '' }}>Tahun Ini</option>
                    <option value="custom" {{ $periode === 'custom' ? 'selected' : '' }}>Custom</option>
                </select>
            </div>

            <div class="custom-date-range {{ $periode === 'custom' ? 'show' : '' }}" id="customDateRange">
                <div class="filter-group">
                    <label class="filter-label">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="filter-input" 
                           value="{{ $periode === 'custom' ? $tanggalMulai->format('Y-m-d') : date('Y-m-d') }}">
                </div>

                <div class="filter-group">
                    <label class="filter-label">Tanggal Akhir</label>
                    <input type="date" name="tanggal_akhir" class="filter-input" 
                           value="{{ $periode === 'custom' ? $tanggalAkhir->format('Y-m-d') : date('Y-m-d') }}">
                </div>
            </div>

            <button type="submit" class="btn-filter">🔍 Tampilkan</button>
        </form>
    </div>

    <!-- Search Box -->
    <div class="search-section">
        <form action="{{ route('finances.index') }}" method="GET" class="search-box">
            <input type="hidden" name="periode" value="{{ $periode }}">
            @if($periode === 'custom')
                <input type="hidden" name="tanggal_mulai" value="{{ $tanggalMulai->format('Y-m-d') }}">
                <input type="hidden" name="tanggal_akhir" value="{{ $tanggalAkhir->format('Y-m-d') }}">
            @endif
            <input type="text" name="search" class="search-input" 
                   placeholder="🔎 Cari berdasarkan ID, nama pelanggan, layanan, atau item..."
                   value="{{ $search }}">
            <button type="submit" class="btn-search">Cari</button>
        </form>
    </div>

    <!-- Summary -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-title">💵 Total Keseluruhan</div>
            <div class="stat-value" style="color:#1e40af;">
                Rp {{ number_format($summary['total_keseluruhan'], 0, ',', '.') }}
            </div>
            <div class="stat-subtitle">Total nilai semua transaksi</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-title">✅ Uang Masuk</div>
            <div class="stat-value" style="color:#065f46;">
                Rp {{ number_format($summary['total_pendapatan'], 0, ',', '.') }}
            </div>
            <div class="stat-subtitle">{{ $summary['jumlah_lunas'] }} transaksi lunas</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-title">⏳ Belum Dibayar</div>
            <div class="stat-value" style="color:#dc2626;">
                Rp {{ number_format($summary['total_piutang'], 0, ',', '.') }}
            </div>
            <div class="stat-subtitle">{{ $summary['jumlah_belum_lunas'] }} transaksi belum lunas</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-title">📄 Total Transaksi</div>
            <div class="stat-value" style="color:#6b21a8;">
                {{ $summary['total_transaction'] }}
            </div>
            <div class="stat-subtitle">{{ $summary['jumlah_pelanggan'] }} pelanggan</div>
        </div>
    </div>

    <!-- Detail Breakdown -->
    <div class="detail-grid">
        <div class="card">
            <h3>💳 Metode Pembayaran (Uang Masuk)</h3>
            <div class="detail-row"><span>Tunai</span><span>Rp {{ number_format($summary['tunai'], 0, ',', '.') }}</span></div>
            <div class="detail-row"><span>Transfer</span><span>Rp {{ number_format($summary['transfer'], 0, ',', '.') }}</span></div>
            <div class="detail-row"><span>QRIS</span><span>Rp {{ number_format($summary['qris'], 0, ',', '.') }}</span></div>
            <div class="detail-row"><span>E-Wallet</span><span>Rp {{ number_format($summary['e_wallet'], 0, ',', '.') }}</span></div>
        </div>

        <div class="card">
            <h3>📊 Status Pembayaran</h3>
            <div class="detail-row">
                <span>✅ Lunas</span>
                <span>{{ $summary['jumlah_lunas'] }} transaksi</span>
            </div>
            <div class="detail-row">
                <span>💰 Down Payment (DP)</span>
                <span>{{ $summary['jumlah_dp'] }} transaksi</span>
            </div>
            <div class="detail-row">
                <span>⏳ Belum Lunas</span>
                <span>{{ $summary['jumlah_belum_lunas'] }} transaksi</span>
            </div>
        </div>

        <div class="card">
            <h3>⭐ Layanan Populer</h3>
            @forelse($summary['layanan_populer'] as $layanan)
                <div class="detail-row">
                    <span>{{ $layanan['nama'] }}</span>
                    <span>{{ $layanan['jumlah'] }} transaksi</span>
                </div>
            @empty
                <div class="detail-row">
                    <span style="color: #6b7280; font-style: italic;">Belum ada data layanan</span>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <h3 style="display:flex;align-items:center;justify-content:space-between;">📋 Rincian Transaksi
            <form action="{{ route('finances.export') }}" method="POST" style="display:flex;gap:0.5rem;align-items:center;">
                @csrf
                <input type="hidden" name="format" value="pdf">
                <input type="date" name="tanggal_mulai" class="filter-input" style="padding:0.4rem;min-width:130px;" value="{{ $periode === 'custom' ? $tanggalMulai->format('Y-m-d') : '' }}">
                <input type="date" name="tanggal_akhir" class="filter-input" style="padding:0.4rem;min-width:130px;" value="{{ $periode === 'custom' ? $tanggalAkhir->format('Y-m-d') : '' }}">
                <button type="submit" class="btn-filter" style="padding:0.5rem 0.8rem;">📄 Export PDF</button>
            </form>
        </h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Item & Layanan</th>
                        <th>Kasir</th>
                        <th style="text-align:right;">Total Harga</th>
                        <th style="text-align:right;">Dibayar</th>
                        <th style="text-align:right;">Sisa</th>
                        <th style="text-align:center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaction as $t)
                        <tr>
                            <td><code style="background: #f3f4f6; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem;">{{ $t->id_transaksi }}</code></td>
                            <td style="white-space: nowrap;">{{ $t->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                            <td>
                                <strong>{{ $t->nama_pelanggan }}</strong><br>
                                <small style="color: #6b7280;">{{ $t->nomor_whatsapp }}</small>
                            </td>
                            <td>
                                @if($t->items && $t->items->count() > 0)
                                    {{-- MULTI-ITEM TRANSACTION --}}
                                    <span class="item-count-badge">📦 {{ $t->items->count() }} item</span>
                                    <div class="item-list">
                                        @foreach($t->items as $item)
                                            <div class="item-entry">
                                                <strong>{{ $item->nama_barang }}</strong>
                                                @if($item->warna)
                                                    ({{ $item->warna }})
                                                @endif
                                                <br>
                                                <small style="color: #6b7280;">{{ $item->jenis_layanan }} • {{ $item->qty }} pcs</small>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    {{-- SINGLE-ITEM TRANSACTION (Legacy) --}}
                                    <strong>{{ $t->item }}</strong>
                                    @if($t->warna)
                                        <br><small style="color: #6b7280;">Warna: {{ $t->warna }}</small>
                                    @endif
                                    @if($t->nama_layanan)
                                        <br><small style="color: #6b7280;">{{ $t->nama_layanan }}</small>
                                    @endif
                                @endif
                            </td>
                            <td>{{ $t->kasir->name ?? 'N/A' }}</td>
                            <td class="price-cell">
                                Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="price-cell" style="color: #065f46;">
                                Rp {{ number_format($t->jumlah_dibayar, 0, ',', '.') }}
                            </td>
                            <td class="price-cell" style="color: {{ $t->sisa_pembayaran > 0 ? '#dc2626' : '#6b7280' }};">
                                Rp {{ number_format($t->sisa_pembayaran, 0, ',', '.') }}
                            </td>
                            <td style="text-align: center;">
                                @if($t->sisa_pembayaran == 0)
                                    <span class="status-badge status-lunas">✅ Lunas</span>
                                @elseif($t->jumlah_dibayar > 0)
                                    <span class="status-badge status-dp">💰 DP</span>
                                @else
                                    <span class="status-badge status-piutang">⏳ Piutang</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <div class="empty-icon">📭</div>
                                    <h3 class="empty-title">Tidak ada transaksi dalam periode ini</h3>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function toggleCustomDate() {
        const periodeSelect = document.getElementById('periodeSelect');
        const customDateRange = document.getElementById('customDateRange');
        
        if (periodeSelect.value === 'custom') {
            customDateRange.classList.add('show');
        } else {
            customDateRange.classList.remove('show');
            // Auto submit form jika bukan custom
            document.getElementById('filterForm').submit();
        }
    }
</script>
@endsection