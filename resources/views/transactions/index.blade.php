@extends('layouts.app')

@section('title', 'Transaksi')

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

    .transactions-container {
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

    .btn-add {
        background: linear-gradient(135deg, #5DA7DB 100%);
        color: #ffffff;
        font-weight: 700;
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 4px 12px rgba(79, 138, 139, 0.3);
        transition: all 0.3s ease;
        border: none;
    }

    .btn-add:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px #a3cdebff;
    }

    /* Status Cards */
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

    .stat-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: #6b7280;
        text-transform: uppercase;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .stat-icon { font-size: 1.75rem; }
    .stat-value {
        font-size: 2rem;
        font-weight: bold;
        background: linear-gradient(135deg, #000000 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Filter/Search */
    .search-section {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        animation: fadeIn 0.6s ease-out 0.2s both;
    }

    .search-form {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .search-input, .filter-select {
        flex: 1;
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
        border: 1.5px solid #e5e7eb;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .search-input:focus, .filter-select:focus {
        border-color: #a3cdebff;
        box-shadow: 0 0 0 3px rgba(79, 138, 139, 0.1);
        outline: none;
    }

    .btn-filter {
        background: linear-gradient(135deg, #5DA7DB 100%);
        color: #fff;
        font-weight: 700;
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px #a3cdebff;
    }

    /* Table */
    .table-container {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        animation: fadeIn 0.6s ease-out 0.3s both;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table thead {
        background: linear-gradient(135deg, #000000 100%);
    }

    .data-table th {
        color: #ffffff;
        padding: 1rem;
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-align: left;
    }

    .data-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.3s ease;
    }

    .data-table tbody tr:hover {
        background: linear-gradient(135deg, #E6E6E6 100%);
        transform: scale(1.01);
    }

    .data-table td {
        padding: 1rem;
        font-size: 0.9rem;
        color: #1f2937;
    }

    .price-cell { font-weight: bold; color: #4F8A8B; }

    /* ========== ITEM LIST STYLING ========== */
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

    /* Status Badge */
    .status-badge, .payment-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-badge.proses { background: #FEF3C7; color: #92400E; }
    .status-badge.ready { background: #DBEAFE; color: #1E40AF; }
    .status-badge.done { background: #D1FAE5; color: #065F46; }

    .payment-badge.lunas { background: #D1FAE5; color: #065F46; }
    .payment-badge.belum_lunas { background: #FDE68A; color: #92400E; }
    .payment-badge.dp_50 { background: #FDE68A; color: #92400E; }
    .payment-badge.dp_30 { background: #FDE68A; color: #92400E; }
    .payment-badge.belum_bayar { background: #FEE2E2; color: #991B1B; }
    .payment-badge.bayar_saat_ambil { background: #E0E7FF; color: #3730A3; }

    /* Action Buttons */
    .btn-action {
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        border: 1.5px solid transparent;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-action.edit {
        background: #fff;
        border-color: #1A2A40;
        color: #5DA7DB;
    }

    .btn-action.edit:hover {
        background: #1A2A40;
        color: #fff;
        box-shadow: 0 4px 12px rgba(79, 138, 139, 0.3);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #6b7280;
        animation: fadeIn 0.6s ease-out;
    }

    .empty-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .empty-title {
        font-size: 1.25rem;
        font-weight: bold;
        color: #1f2937;
    }

    .empty-action {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 1rem;
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #5DA7DB 100%);
        color: white;
        border-radius: 0.75rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .empty-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px #a3cdebff;
    }

    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.5rem;
        margin-top: 2rem;
        padding: 1rem 0;
    }

    .pagination svg {
        width: 1rem !important;
        height: 1rem !important;
    }

    .pagination a,
    .pagination span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 0.75rem;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        text-decoration: none;
        color: #374151;
        font-weight: 500;
        font-size: 0.875rem;
        min-width: 2.5rem;
        transition: all 0.3s ease;
    }

    .pagination a:hover {
        background-color: #f3f4f6;
        border-color: #5DA7DB;
        color: #5DA7DB;
    }

    .pagination .active span {
        background: linear-gradient(135deg, #5DA7DB 0%, #4a8db8 100%);
        color: white;
        border-color: #5DA7DB;
    }

    .pagination .disabled span {
        color: #d1d5db;
        cursor: not-allowed;
        border-color: #e5e7eb;
    }

    .pagination .disabled span:hover {
        background-color: transparent;
        border-color: #e5e7eb;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .search-form {
            flex-direction: column;
        }

        .pagination {
            flex-wrap: wrap;
            gap: 0.25rem;
        }

        .pagination a,
        .pagination span {
            padding: 0.375rem 0.5rem;
            min-width: 2rem;
            font-size: 0.75rem;
        }
    }
</style>

<div class="transactions-container">
    <div class="page-header-section">
        <h1 class="page-title">Transaksi</h1>
 
        {{-- Tombol Tambah Transaksi: hanya kasir & pemilik --}}
        @if(Auth::user()->canCreateTransactions())
            <a href="{{ route('transactions.create') }}" class="btn-add">
                <span>➕</span> Tambah Transaksi
            </a>
        @endif
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <!-- Card Proses (Clickable) -->
        <div class="stat-card" 
            onclick="filterByStatus('proses')" 
            style="cursor: pointer; transition: all 0.3s ease;"
            onmouseover="this.style.transform='translateY(-4px)'"
            onmouseout="this.style.transform='translateY(0)'">
            <div class="stat-content">
                <div class="stat-header">⏱️ Proses</div>
                <div class="stat-value">{{ $statusCounts['proses'] }}</div>
            </div>
        </div>

        <!-- Card Ready (Clickable) -->
        <div class="stat-card" 
            onclick="filterByStatus('ready')" 
            style="cursor: pointer; transition: all 0.3s ease;"
            onmouseover="this.style.transform='translateY(-4px)'"
            onmouseout="this.style.transform='translateY(0)'">
            <div class="stat-content">
                <div class="stat-header">✅ Ready</div>
                <div class="stat-value">{{ $statusCounts['ready'] }}</div>
            </div>
        </div>

        <!-- Card Selesai (Clickable) -->
        <div class="stat-card" 
            onclick="filterByStatus('done')" 
            style="cursor: pointer; transition: all 0.3s ease;"
            onmouseover="this.style.transform='translateY(-4px)'"
            onmouseout="this.style.transform='translateY(0)'">
            <div class="stat-content">
                <div class="stat-header">🎉 Selesai</div>
                <div class="stat-value">{{ $statusCounts['done'] }}</div>
            </div>
        </div>
    </div>

    <script>
        function filterByStatus(status) {
            const url = new URL(window.location.href);
            url.searchParams.set('status', status);
            window.location.href = url.toString();
        }
    </script>

    <div class="search-section">
        <form action="{{ route('transactions.index') }}" method="GET" class="search-form">
            <input type="text" name="search" class="search-input" placeholder="Cari pelanggan, nomor WA, atau ID transaksi..." value="{{ request('search') }}">
            <select name="status" class="filter-select">
                <option value="">Semua Status</option>
                <option value="proses" {{ request('status') === 'proses' ? 'selected' : '' }}>Proses</option>
                <option value="ready" {{ request('status') === 'ready' ? 'selected' : '' }}>Ready</option>
                <option value="done" {{ request('status') === 'done' ? 'selected' : '' }}>Selesai</option>
            </select>
            <button type="submit" class="btn-filter">🔎 Filter</button>
        </form>
    </div>

    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pelanggan</th>
                    <th>ID Transaksi</th>
                    <th>Item & Layanan</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaction as $index => $t)
                    <tr>
                        <td>{{ $transaction->firstItem() + $index }}</td>
                        <td>
                            <strong>{{ $t->nama_pelanggan }}</strong><br>
                            <small style="color: #6b7280;">{{ $t->nomor_whatsapp }}</small>
                        </td>
                        <td><code style="background: #f3f4f6; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.75rem;">{{ $t->id_transaksi }}</code></td>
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
                        <td><span class="status-badge {{ strtolower($t->status_pekerjaan) }}">{{ ucfirst($t->status_pekerjaan) }}</span></td>
                        <td><span class="payment-badge {{ strtolower($t->status_pembayaran) }}">{{ ucfirst(str_replace('_',' ',$t->status_pembayaran)) }}</span></td>
                        <td class="price-cell">
                            <strong>Rp {{ number_format($t->jumlah_dibayar, 0, ',', '.') }}</strong>
                            @if($t->sisa_pembayaran > 0)
                                <br>
                                <small style="color:#dc2626;">
                                    Sisa: Rp {{ number_format($t->sisa_pembayaran, 0, ',', '.') }}
                                </small>
                            @endif
                        </td>
                        <td><a href="{{ route('transactions.edit', $t->id) }}" class="btn-action edit">✏️ Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8">
                        <div class="empty-state">
                            <div class="empty-icon">📭</div>
                            <h3 class="empty-title">Belum Ada Transaksi</h3>
                            <a href="{{ route('transactions.create') }}" class="empty-action">➕ Tambah Transaksi</a>
                        </div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transaction->hasPages())
        <div class="pagination">{{ $transaction->links() }}</div>
    @endif
</div>
@endsection