@extends('layouts.app')

@section('title', 'Layanan & Harga')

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

    .services-container {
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
        box-shadow: 0 8px 20px #E6E6E6;
    }

    /* Stats Cards */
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
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px #a3cdebff;
    }

    .stat-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }

    .stat-icon {
        font-size: 1.75rem;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: bold;
        background: linear-gradient(135deg, #000000 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Search Section */
    .search-section {
        background: #ffffff;
        border: 1px solid #E6E6E6;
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

    .search-input {
        flex: 1;
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
        border: 1.5px solid #E6E6E6;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .search-input:focus {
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

    .data-table thead th {
        color: #ffffff;
        padding: 1rem;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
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

    .price-cell {
        font-weight: bold;
        color: #5DA7DB;
    }

    /* Status Badge */
    .status-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-badge.aktif {
        background: linear-gradient(135deg, #5DA7DB 100%);
        color: white;
    }

    .status-badge.nonaktif {
        background: linear-gradient(135deg, #e5e7eb 0%, #9ca3af 100%);
        color: #374151;
    }

    /* Action Buttons */
    .btn-action {
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        border: 1.5px solid transparent;
        cursor: pointer;
        transition: all 0.3s ease;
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

    .btn-action.delete {
        background: #fff;
        border-color: #dc2626;
        color: #dc2626;
    }

    .btn-action.delete:hover {
        background: #dc2626;
        color: #fff;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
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
        box-shadow: 0 8px 20px  #a3cdebff;
    }
</style>

<div class="services-container">
    <div class="page-header-section">
        <h1 class="page-title">Layanan</h1>
        <a href="{{ route('services.create') }}" class="btn-add">
            <span>➕</span> Tambah Layanan
        </a>
    </div>

    <!-- Stats Cards - Clickable -->
    <div class="stats-grid">
        <!-- Card 1: Total Layanan (Reset filter) -->
        <a href="{{ route('services.index') }}" 
        class="stat-card {{ request()->routeIs('services.index') && !request('status') ? 'active' : '' }}"
        style="text-decoration: none; cursor: pointer; transition: all 0.3s ease;"
        onmouseover="this.style.transform='translateY(-4px)'"
        onmouseout="this.style.transform='translateY(0)'">
            <div class="stat-content">
                <div class="stat-header">📋 Total Layanan</div>
                <div class="stat-value">{{ $services->total() }}</div>
            </div>
        </a>

        <!-- Card 2: Layanan Aktif (Filter status aktif) -->
        <a href="{{ route('services.index', ['status' => 'aktif']) }}" 
        class="stat-card {{ request('status') === 'aktif' ? 'active' : '' }}"
        style="text-decoration: none; cursor: pointer; transition: all 0.3s ease;"
        onmouseover="this.style.transform='translateY(-4px)'"
        onmouseout="this.style.transform='translateY(0)'">
            <div class="stat-content">
                <div class="stat-header">✅ Aktif</div>
                <div class="stat-value">{{ \App\Models\Service::where('status_layanan', 'aktif')->count() }}</div>
            </div>
        </a>

        <!-- Card 3: Layanan Nonaktif (Filter status nonaktif) -->
        <a href="{{ route('services.index', ['status' => 'nonaktif']) }}" 
        class="stat-card {{ request('status') === 'nonaktif' ? 'active' : '' }}"
        style="text-decoration: none; cursor: pointer; transition: all 0.3s ease;"
        onmouseover="this.style.transform='translateY(-4px)'"
        onmouseout="this.style.transform='translateY(0)'">
            <div class="stat-content">
                <div class="stat-header">⛔ Nonaktif</div>
                <div class="stat-value">{{ \App\Models\Service::where('status_layanan', 'nonaktif')->count() }}</div>
            </div>
        </a>
    </div>

    <div class="search-section">
        <form action="{{ route('services.index') }}" method="GET" class="search-form">
            <input type="text" name="search" class="search-input" placeholder="Cari nama layanan, kategori, atau harga..." value="{{ request('search') }}">
            <button type="submit" class="btn-filter">🔎 Cari</button>
        </form>
    </div>

    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Layanan</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Estimasi</th>
                    <th>Status</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $index => $item)
                    <tr>
                        <td>{{ $services->firstItem() + $index }}</td>
                        <td>{{ $item->nama_layanan }}</td>
                        <td>{{ ucfirst($item->kategori_layanan) }}</td>
                        <td class="price-cell">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>{{ ucfirst($item->estimasi_waktu) }} ({{ $item->estimasi_hari }} hari)</td>
                        <td><span class="status-badge {{ strtolower($item->status_layanan) }}">{{ ucfirst($item->status_layanan) }}</span></td>
                        <td style="text-align:center;">
                            <a href="{{ route('services.edit', $item->id) }}" class="btn-action edit">✏️ Edit</a>
                            <form action="{{ route('services.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action delete">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">
                        <div class="empty-state">
                            <div class="empty-icon">🏷️</div>
                            <h3 class="empty-title">Belum Ada Layanan</h3>
                            <a href="{{ route('services.create') }}" class="empty-action">➕ Tambah Layanan</a>
                        </div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($services->hasPages())
        <div class="pagination">{{ $services->links() }}</div>
    @endif
</div>
@endsection
