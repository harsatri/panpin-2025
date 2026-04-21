@extends('layouts.app')

@section('title', 'Dashboard - Panpin Shoe Treatment')

@section('content')
<style>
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
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        animation: fadeInScale 0.6s ease-out both;
        position: relative;
        overflow: hidden;
        min-height: 180px; 
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }

    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }
    .stat-card:nth-child(4) { animation-delay: 0.4s; }

    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.8) translateY(20px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #ffffff 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 0; /* Di belakang konten */
    }

    .stat-card:hover::before {
        opacity: 1;
    }

    .stat-card:hover {
        transform: translateY(-10px) scale(1.03);
        box-shadow: 0 20px 40px #b8d8f0ff;
    }

    .stat-icon {
        width: 4rem;
        height: 4rem;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 2rem;
        transition: all 0.4s ease;
        position: relative;
        z-index: 2; /* Di depan background */
        flex-shrink: 0;
    }

    .stat-card:hover .stat-icon {
        transform: rotate(360deg) scale(1.2);
    }

    .stat-icon.green {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); 
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }

    .stat-icon.blue {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); 
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }

    .stat-icon.orange {
    background: linear-gradient(135deg, #fed7aa 0%, #fdba74 100%); 
    box-shadow: 0 4px 15px rgba(234, 88, 12, 0.3);
    }

    .stat-icon.purple {
        background: linear-gradient(135deg, #e9d5ff 0%, #d8b4fe 100%); 
        box-shadow: 0 4px 15px rgba(147, 51, 234, 0.3);
    }

    .stat-title {
        color: #6b7280;
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 2; /* Di depan background */
        flex-shrink: 0;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: bold;
        background: linear-gradient(135deg, #000000 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        position: relative;
        z-index: 2; /* Di depan background */
        animation: countUp 1s ease-out;
        flex-shrink: 0; 
        line-height: 1.2;
        margin-bottom: 0.25rem;
    }

    .stat-content {
        display: flex;
        flex-direction: column;
        gap: 0;
        position: relative;
        z-index: 2;
        width: 100%;
    }

    @keyframes countUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ==================== STAT CARD PREMIUM ==================== */
    .stat-card-premium {
        background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
        border: 1px solid #e5e7eb;
        min-height: 180px;
        height: auto !important;
    }

    .stat-card-premium .stat-icon {
        background: linear-gradient(135deg, #e9d5ff 0%, #d8b4fe 100%);
        box-shadow: 0 4px 15px rgba(147, 51, 234, 0.3);
    }

    .stat-card-premium .stat-title {
        color: #6b7280;
        position: relative;
        z-index: 2;
    }

    .stat-card-premium .stat-value {
        background: linear-gradient(135deg, #000000 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        position: relative;
        z-index: 2;
    }

    .stat-detail {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.5rem;
        position: relative;
        z-index: 2;
        line-height: 1.4;
        font-weight: 500;
        display: block !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    .stat-card-premium .stat-detail {
        color: #6b7280 !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    /* Hover state untuk premium card */
    .stat-card-premium:hover .stat-title,
    .stat-card-premium:hover .stat-value,
    .stat-card-premium:hover .stat-detail {
        opacity: 1; /* Pastikan tetap visible */
    }

    /* ==================== CHARTS ==================== */
    .charts-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
        animation: slideInUp 0.6s ease-out 0.3s both;
    }

    .chart-card {
        background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        animation: scaleIn 0.6s ease-out both;
        max-width: 100%;
    }

    .chart-card canvas {
        max-height: 300px !important;
    }

    .chart-payment {
        grid-column: 1 / -1;
        margin-bottom: 2rem;
        animation: slideInUp 0.6s ease-out 0.6s both;
    }

    .chart-card:nth-child(1) { animation-delay: 0.4s; }
    .chart-card:nth-child(2) { animation-delay: 0.5s; }

    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .chart-card:hover {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transform: translateY(-5px);
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .chart-title {
        font-size: 1.25rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, #000000 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .period-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .period-btn {
        padding: 0.5rem 1rem;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-weight: 500;
        color: #6b7280;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .period-btn:hover {
        border-color: #E6E6E6;
        color: #5DA7DB;
        transform: translateY(-2px);
    }

    .period-btn.active {
        background: linear-gradient(135deg, #E6E6E6 100%);
        color: #ffffff;
        border-color: #5DA7DB;
    }

    .chart-container {
        position: relative;
        height: 300px;
        max-height: 350px;
        min-height: 250px;
    }

    .recent-transactions {
        background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        padding: 1.5rem;
        animation: slideInUp 0.6s ease-out 0.6s both;
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .transaction-item {
        background-color: #ffffff;
        padding: 1.25rem;
        border-radius: 0.75rem;
        border: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
        animation: fadeIn 0.5s ease-out both;
    }

    .transaction-item:nth-child(1) { animation-delay: 0.7s; }
    .transaction-item:nth-child(2) { animation-delay: 0.8s; }
    .transaction-item:nth-child(3) { animation-delay: 0.9s; }
    .transaction-item:nth-child(4) { animation-delay: 1.0s; }
    .transaction-item:nth-child(5) { animation-delay: 1.1s; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .transaction-item:hover {
        transform: translateX(5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        border-color: #5DA7DB;
    }

    .badge {
        display: inline-block;
        padding: 0.375rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        animation: pulse 2s ease-in-out infinite;
    }

    .badge-yellow {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
    }

    .badge-blue {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
    }

    .badge-green {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        animation: slideInRight 0.6s ease-out 0.3s both;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: bold;
        background: linear-gradient(135deg, #000000 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .view-all {
        color: #1A2A40;
        text-decoration: none;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
    }

    .view-all:hover {
        gap: 0.75rem;
        transform: translateX(5px);
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #6b7280;
        animation: fadeIn 1s ease-out;
    }

    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .chart-filters {
        display: flex;
        gap: 1rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
        align-items: end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .filter-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
    }

    .filter-buttons {
        display: flex;
        gap: 0.5rem;
        background: #f3f4f6;
        padding: 0.25rem;
        border-radius: 0.5rem;
    }

    .filter-btn {
        padding: 0.5rem 1rem;
        border: none;
        background: transparent;
        border-radius: 0.375rem;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 500;
        color: #6b7280;
    }

    .filter-btn:hover {
        background: #e5e7eb;
        color: #1f2937;
    }

    .filter-btn.active {
        background: linear-gradient(135deg, #1A2A40 100%);
        color: #ffffff;
        box-shadow: 0 2px 8px #5DA7DB;
    }

    .date-range-inputs {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .date-range-inputs input {
        padding: 0.5rem;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        font-size: 0.875rem;
    }

    .btn-apply {
        background: linear-gradient(135deg, #1A2A40 100%);
        color: white;
        border: none;
        border-radius: 0.375rem;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.875rem;
        padding: 0.5rem 1rem;
    }

    .btn-apply:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px #a3cdebff;
    }

    .page-header {
        font-size: 2rem;
        font-weight: 800;
        background: linear-gradient(135deg, #000000 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    @keyframes highlight {
        0%, 100% {
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        50% {
            box-shadow: 0 0 0 4px rgba(79, 138, 139, 0.2), 0 4px 20px rgba(0,0,0,0.1);
            transform: scale(1.01);
        }
    }

    /* ==================== RESPONSIVE ==================== */
    @media (max-width: 1024px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }
        
        .chart-payment {
            grid-column: 1;
        }
    }

    @media (max-width: 768px) {
        .chart-container {
            height: 250px;
            max-height: 300px;
        }
        
        .charts-grid {
            grid-template-columns: 1fr;
        }

        .stat-card,
        .stat-card-premium {
            height: 160px;
            min-height: 160px;
            max-height: 180px;
        }

        .stat-value {
            font-size: 1.75rem;
        }
    }

    @media (max-width: 480px) {
        .chart-container {
            height: 200px;
            max-height: 250px;
        }

        .stat-card,
        .stat-card-premium {
            height: 150px;
            min-height: 150px;
            max-height: 170px;
        }

        .stat-icon {
            width: 3rem;
            height: 3rem;
            font-size: 1.5rem;
        }
    }
</style>

<h1 class="page-header">Selamat datang, {{ Auth::user()->name }} !</h1>

<!-- Stats Cards - Clickable -->
<div class="stats-grid">
    <!-- Card 1: Pendapatan Hari Ini (Link ke Laporan Keuangan periode hari ini) -->
    <a href="{{ route('finances.index', ['periode' => 'harian']) }}" 
       class="stat-card {{ request()->routeIs('finances.index') && request('periode') === 'harian' ? 'active' : '' }}"
       style="text-decoration: none; cursor: pointer; transition: all 0.3s ease;"
       onmouseover="this.style.transform='translateY(-4px)'"
       onmouseout="this.style.transform='translateY(0)'">
        <div class="stat-icon green">
            💵
        </div>
        <div class="stat-content">
            <div class="stat-title">Pendapatan Hari Ini</div>
            <div class="stat-value">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
        </div>
    </a>

    <!-- Card 2: Transaksi Hari Ini (Scroll ke section transaksi) -->
    <a href="#transaksi-terbaru" 
       class="stat-card"
       style="text-decoration: none; cursor: pointer; transition: all 0.3s ease;"
       onclick="scrollToTransactions(event)"
       onmouseover="this.style.transform='translateY(-4px)'"
       onmouseout="this.style.transform='translateY(0)'">
        <div class="stat-icon blue">
            📄
        </div>
        <div class="stat-content">
            <div class="stat-title">Transaksi Hari Ini</div>
            <div class="stat-value">{{ $todayTransactions }}</div>
        </div>
    </a>

    <!-- Card 3: Sedang Dikerjakan (Link ke Transaksi filter status proses) -->
    <a href="{{ route('transactions.index', ['status' => 'proses']) }}" 
       class="stat-card {{ request()->routeIs('transactions.index') && request('status') === 'proses' ? 'active' : '' }}"
       style="text-decoration: none; cursor: pointer; transition: all 0.3s ease;"
       onmouseover="this.style.transform='translateY(-4px)'"
       onmouseout="this.style.transform='translateY(0)'">
        <div class="stat-icon orange">
            ⏱️
        </div>
        <div class="stat-content">
            <div class="stat-title">Sedang Dikerjakan</div>
            <div class="stat-value">{{ $inProgress }}</div>
        </div>
    </a>
</div>

{{-- Card Total Pengguna (Pemilik Only) - Clickable --}}
@if(Auth::user()->isPemilik() && $additionalStats)
    <div class="stats-grid" style="margin-top: 1.5rem; margin-bottom: 1.5rem;">
        <a href="{{ route('users.index') }}" class="stat-card stat-card-premium stat-card-clickable" style="text-decoration: none; color: inherit; cursor: pointer;">
            <div class="stat-icon purple">👥</div>
            <div style="width: 100%;">
                <div class="stat-title">Total Pengguna</div>
                <div class="stat-value">{{ $additionalStats['total_users'] }}</div>
                <div class="stat-detail">
                    {{ $additionalStats['total_kasir'] }} Kasir • {{ $additionalStats['total_teknisi'] }} Teknisi
                </div>
            </div>
        </a>
    </div>
@endif

<!-- Charts with Filters -->
<div class="charts-grid">
    <!-- Revenue Chart -->
    <div class="chart-card">
        <h3 class="chart-title">Grafik Pendapatan</h3>
        <div class="chart-filters">
            <div class="filter-group">
                <div class="filter-buttons" id="revenuePeriodButtons">
                    <button class="filter-btn active" data-period="today">Hari Ini</button> 
                    <button class="filter-btn" data-period="week">Minggu ini</button>
                    <button class="filter-btn" data-period="month">Bulan ini</button>
                    <button class="filter-btn" data-period="year">Tahun ini</button>
                    <button class="filter-btn" data-period="custom">Custom</button>
                </div>
            </div>
            
            <div class="filter-group" id="revenueCustomRange" style="display: none;">
                <span class="filter-label">Rentang Tanggal</span>
                <div class="date-range-inputs">
                    <input type="date" id="revenueStartDate" value="{{ date('Y-m-d', strtotime('-7 days')) }}">
                    <span>—</span>
                    <input type="date" id="revenueEndDate" value="{{ date('Y-m-d') }}">
                    <button class="btn-apply" onclick="applyRevenueFilter()">Terapkan</button>
                </div>
            </div>
        </div>
        
        <div class="chart-container">
            <canvas id="revenueChart" height="300"></canvas>
        </div>
    </div>

    <!-- Service Distribution Chart -->
    <div class="chart-card">
        <h3 class="chart-title">Distribusi Layanan</h3>
        <div class="chart-filters">
            <div class="filter-group">
                <div class="filter-buttons" id="servicePeriodButtons">
                    <button class="filter-btn active" data-period="today">Hari Ini</button>
                    <button class="filter-btn" data-period="week">Minggu ini</button>
                    <button class="filter-btn" data-period="month">Bulan ini</button>
                    <button class="filter-btn" data-period="year">Tahun ini</button>
                    <button class="filter-btn" data-period="custom">Custom</button>
                </div>
            </div>
            
            <div class="filter-group" id="serviceCustomRange" style="display: none;">
                <span class="filter-label">Rentang Tanggal</span>
                <div class="date-range-inputs">
                    <input type="date" id="serviceStartDate" value="{{ date('Y-m-01') }}">
                    <span>—</span>
                    <input type="date" id="serviceEndDate" value="{{ date('Y-m-d') }}">
                    <button class="btn-apply" onclick="applyServiceFilter()">Terapkan</button>
                </div>
            </div>
        </div>
        
        <div class="chart-container">
            <canvas id="serviceChart" height="300"></canvas>
        </div>
    </div>
</div>

<!-- Payment Method Chart -->
<div class="chart-card chart-payment">
    <h3 class="chart-title">Metode Pembayaran</h3>
    <div class="chart-filters">
        <div class="filter-group">
            <div class="filter-buttons" id="paymentPeriodButtons">
                <button class="filter-btn active" data-period="today">Hari Ini</button>
                <button class="filter-btn" data-period="week">Minggu ini</button>
                <button class="filter-btn" data-period="month">Bulan ini</button>
                <button class="filter-btn" data-period="year">Tahun ini</button>
                <button class="filter-btn" data-period="custom">Custom</button>
            </div>
        </div>
        
        <div class="filter-group" id="paymentCustomRange" style="display: none;">
            <span class="filter-label">Rentang Tanggal</span>
            <div class="date-range-inputs">
                <input type="date" id="paymentStartDate" value="{{ date('Y-m-01') }}">
                <span>—</span>
                <input type="date" id="paymentEndDate" value="{{ date('Y-m-d') }}">
                <button class="btn-apply" onclick="applyPaymentFilter()">Terapkan</button>
            </div>
        </div>
    </div>
    
    <div class="chart-container">
        <canvas id="paymentChart" height="300"></canvas>
    </div>
</div>

<!-- Transaksi Terbaru Section -->
<div class="card" id="transaksi-terbaru" style="scroll-margin-top: 100px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div>
            <h3 style="margin: 0; font-size: 1.5rem; font-weight: 700; color: #1f2937;">📋 Transaksi Hari Ini</h3>
            <p style="margin: 0.5rem 0 0 0; font-size: 0.875rem; color: #6b7280;">
                {{ \Carbon\Carbon::now()->format('d F Y') }}
            </p>
        </div>
        <a href="{{ route('transactions.index') }}" 
           style="padding: 0.75rem 1.25rem; background: linear-gradient(135deg, #5DA7DB 100%); color: white; border-radius: 0.5rem; text-decoration: none; font-weight: 600; font-size: 0.875rem; display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.3s ease;">
            Lihat Semua
            <span>→</span>
        </a>
    </div>

    <div style="overflow-x: auto; border: 1px solid #e5e7eb; border-radius: 0.75rem;">
        <table style="width: 100%; border-collapse: collapse; background: white;">
            <thead>
                <tr style="background: linear-gradient(135deg, #000000 0%, #1f2937 100%);">
                    <th style="padding: 1rem; text-align: left; font-weight: 700; color: white; font-size: 0.875rem; white-space: nowrap;">ID Transaksi</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 700; color: white; font-size: 0.875rem; white-space: nowrap;">Waktu</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 700; color: white; font-size: 0.875rem; white-space: nowrap;">Pelanggan</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 700; color: white; font-size: 0.875rem; white-space: nowrap;">Layanan</th>
                    <th style="padding: 1rem; text-align: right; font-weight: 700; color: white; font-size: 0.875rem; white-space: nowrap;">Total</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 700; color: white; font-size: 0.875rem; white-space: nowrap;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $transaction)
                    <tr style="border-bottom: 1px solid #f3f4f6; transition: all 0.3s ease;" 
                        onmouseover="this.style.background='linear-gradient(135deg, rgba(251, 212, 109, 0.05) 0%, rgba(79, 138, 139, 0.05) 100%)'"
                        onmouseout="this.style.background='white'">
                        
                        <!-- ID Transaksi -->
                        <td style="padding: 1rem; vertical-align: top;">
                            <strong style="color: #4F8A8B; font-weight: 700; font-size: 0.875rem;">
                                {{ $transaction->id_transaksi }}
                            </strong>
                        </td>
                        
                        <!-- Waktu -->
                        <td style="padding: 1rem; vertical-align: top; white-space: nowrap;">
                            <div style="font-weight: 600; color: #1f2937; font-size: 0.875rem;">
                                {{ $transaction->tanggal_transaksi->format('H:i') }} WIB
                            </div>
                            <div style="font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem;">
                                {{ $transaction->tanggal_transaksi->diffForHumans() }}
                            </div>
                        </td>
                        
                        <!-- Pelanggan -->
                        <td style="padding: 1rem; vertical-align: top;">
                            <div style="font-weight: 600; color: #1f2937; font-size: 0.875rem;">
                                {{ $transaction->nama_pelanggan }}
                            </div>
                            <div style="font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem;">
                                {{ $transaction->nomor_whatsapp }}
                            </div>
                        </td>
                        
                        <!-- Layanan -->
                        <td style="padding: 1rem; vertical-align: top;">
                            <div style="font-weight: 600; color: #1f2937; font-size: 0.875rem;">
                                {{ $transaction->nama_layanan }}
                            </div>
                            <div style="font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem;">
                                {{ $transaction->item }} • {{ $transaction->jumlah_item }}x
                            </div>
                        </td>
                        
                        <!-- Total -->
                        <td style="padding: 1rem; text-align: right; vertical-align: top;">
                            <strong style="color: #059669; font-weight: 700; font-size: 0.9375rem;">
                                Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}
                            </strong>
                        </td>
                        
                        <!-- Status -->
                        <td style="padding: 1rem; text-align: center; vertical-align: top;">
                            @php
                                $statusConfig = [
                                    'proses' => ['icon' => '⏳', 'text' => 'Proses', 'bg' => '#fef3c7', 'color' => '#d97706'],
                                    'ready' => ['icon' => '✅', 'text' => 'Ready', 'bg' => '#d1fae5', 'color' => '#059669'],
                                    'done' => ['icon' => '🎉', 'text' => 'Selesai', 'bg' => '#dbeafe', 'color' => '#2563eb'],
                                    'diambil' => ['icon' => '📦', 'text' => 'Diambil', 'bg' => '#e5e7eb', 'color' => '#6b7280'],
                                ];
                                $status = $statusConfig[$transaction->status_pekerjaan] ?? ['icon' => '❓', 'text' => 'Unknown', 'bg' => '#f3f4f6', 'color' => '#9ca3af'];
                            @endphp
                            <span style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: {{ $status['bg'] }}; color: {{ $status['color'] }}; border-radius: 9999px; font-size: 0.75rem; font-weight: 700; white-space: nowrap;">
                                <span style="font-size: 1rem;">{{ $status['icon'] }}</span>
                                <span>{{ $status['text'] }}</span>
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 4rem; color: #6b7280;">
                            <div style="font-size: 4rem; margin-bottom: 1.5rem; opacity: 0.5;">📭</div>
                            <div style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.75rem; color: #1f2937;">
                                Belum ada transaksi hari ini
                            </div>
                            <div style="font-size: 0.875rem; color: #9ca3af;">
                                Transaksi yang dibuat hari ini akan muncul di sini secara real-time
                            </div>
                            <a href="{{ route('transactions.create') }}" 
                               style="display: inline-flex; align-items: center; gap: 0.5rem; margin-top: 1.5rem; padding: 0.75rem 1.5rem; background: linear-gradient(135deg, #5DA7DB 100%); color: white; border-radius: 0.5rem; text-decoration: none; font-weight: 600; font-size: 0.875rem; transition: all 0.3s ease;">
                                <span>➕</span>
                                <span>Buat Transaksi Baru</span>
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($recentTransactions->count() > 0)
        <div style="margin-top: 1.5rem; padding: 1rem; background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-radius: 0.75rem; border-left: 4px solid #3b82f6;">
            <div style="display: flex; align-items: center; gap: 0.75rem; font-size: 0.875rem; color: #0369a1;">
                <span style="font-size: 1.5rem;">💡</span>
                <div>
                    <strong style="font-weight: 700;">Info Real-time:</strong> 
                    Menampilkan <strong>{{ $recentTransactions->count() }}</strong> transaksi terbaru hari ini
                    ({{ \Carbon\Carbon::now()->format('d F Y') }})
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
    function scrollToTransactions(event) {
        event.preventDefault();
        
        const element = document.getElementById('transaksi-terbaru');
        if (element) {
            element.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'start' 
            });
            
            // Optional: Highlight animation
            element.style.animation = 'highlight 1s ease';
            setTimeout(() => {
                element.style.animation = '';
            }, 1000);
        }
    }

    // Chart instances
    let revenueChart, serviceChart, paymentChart;

    // Chart.js config
    Chart.defaults.font.family = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto';
    Chart.defaults.font.size = 12;

    // Initialize Revenue Chart
    function initRevenueChart(data) {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        
        if (revenueChart) {
            revenueChart.destroy();
        }

        // Calculate smart Y-axis max
        const maxValue = Math.max(...data.values, 0);
        let yAxisMax;
        
        if (maxValue === 0) {
            yAxisMax = 100000;
        } else if (maxValue < 100000) {
            yAxisMax = 100000;
        } else if (maxValue < 1000000) {
            yAxisMax = Math.ceil(maxValue * 1.3 / 100000) * 100000;
        } else if (maxValue < 10000000) {
            yAxisMax = Math.ceil(maxValue * 1.3 / 1000000) * 1000000;
        } else {
            yAxisMax = Math.ceil(maxValue * 1.3 / 10000000) * 10000000;
        }

        if (yAxisMax > 100000000) yAxisMax = 100000000;

        revenueChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels || [],
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: data.values || [],
                    borderColor: '#1A2A40',
                    backgroundColor: '#E6E6E6',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#5DA7DB',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                aspectRatio: 2,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: yAxisMax,
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000) + 'JT';
                                } else if (value >= 1000) {
                                    return 'Rp ' + (value / 1000) + 'K';
                                }
                                return 'Rp ' + value;
                            }
                        },
                        grid: { color: 'rgba(0, 0, 0, 0.05)' }
                    },
                    x: { 
                        grid: { display: false },
                        ticks: {
                            maxRotation: 45, 
                            minRotation: 0
                        }
                    }
                },
                animation: { duration: 1500, easing: 'easeInOutQuart' }
            }
        });
    }

    // Initialize Service Chart
    function initServiceChart(data) {
        const ctx = document.getElementById('serviceChart').getContext('2d');
        
        if (serviceChart) {
            serviceChart.destroy();
        }

        serviceChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: data.labels || [],
                datasets: [{
                    data: data.values || [],
                    backgroundColor: ['#FBD46D', '#5DA7DB', '#FF894F', '#EA5B6F', '#3CBBB1'],
                    borderWidth: 3,
                    borderColor: '#fff',
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 15, usePointStyle: true }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.parsed + ' transaksi';
                            }
                        }
                    }
                },
                animation: { animateRotate: true, animateScale: true, duration: 1500 }
            }
        });
    }

    // Initialize Payment Chart
    function initPaymentChart(data) {
        const ctx = document.getElementById('paymentChart').getContext('2d');
        
        if (paymentChart) {
            paymentChart.destroy();
        }

        const maxValue = Math.max(...data.values, 0);
        let yAxisMax;
        
        if (maxValue === 0) {
            yAxisMax = 100000;
        } else if (maxValue < 1000000) {
            yAxisMax = Math.ceil(maxValue * 1.3 / 100000) * 100000;
        } else {
            yAxisMax = Math.ceil(maxValue * 1.3 / 1000000) * 1000000;
        }

        paymentChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.labels || [],
                datasets: [{
                    label: 'Jumlah (Rp)',
                    data: data.values || [],
                    backgroundColor: ['#FBD46D', '#5DA7DB', '#FF894F', '#EA5B6F', '#3CBBB1'],
                    borderColor: ['#FBD46D', '#5DA7DB', '#FF894F', '#EA5B6F', '#3CBBB1'],
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: yAxisMax,
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000) + 'JT';
                                } else if (value >= 1000) {
                                    return 'Rp ' + (value / 1000) + 'K';
                                }
                                return 'Rp ' + value;
                            }
                        },
                        grid: { color: 'rgba(0, 0, 0, 0.05)' }
                    },
                    x: { grid: { display: false } }
                },
                animation: { duration: 1500 }
            }
        });
    }

    // Fetch chart data via AJAX
    async function fetchChartData(type, period, startDate = null, endDate = null) {
        try {
            // Show loading placeholder
            showChartLoading(type);
            
            const params = new URLSearchParams({ type, period });
            if (startDate) params.append('start_date', startDate);
            if (endDate) params.append('end_date', endDate);

            const response = await fetch(`{{ route('dashboard.chart-data') }}?${params}`);
            
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            
            const data = await response.json();

            // Hide loading and render chart
            hideChartLoading(type);

            if (type === 'revenue') {
                initRevenueChart(data);
            } else if (type === 'service') {
                initServiceChart(data);
            } else if (type === 'payment') {
                initPaymentChart(data);
            }
        } catch (error) {
            console.error('Error fetching chart data:', error);
            hideChartLoading(type);
            showChartError(type);
        }
    }

    // Show loading state
    function showChartLoading(type) {
        const chartId = type + 'Chart';
        const canvas = document.getElementById(chartId);
        const container = canvas.parentElement;
        
        // Create loading overlay
        const loadingDiv = document.createElement('div');
        loadingDiv.id = type + 'Loading';
        loadingDiv.style.cssText = `
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 0.5rem;
            z-index: 10;
        `;
        loadingDiv.innerHTML = `
            <div style="text-align: center;">
                <div style="border: 3px solid #f3f4f6; border-top: 3px solid #5DA7DB; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 0 auto;"></div>
                <p style="margin-top: 1rem; color: #6b7280; font-size: 0.875rem;">Memuat data...</p>
            </div>
        `;
        
        container.style.position = 'relative';
        container.appendChild(loadingDiv);
        
        // Add spin animation
        if (!document.getElementById('spinAnimation')) {
            const style = document.createElement('style');
            style.id = 'spinAnimation';
            style.textContent = '@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }';
            document.head.appendChild(style);
        }
    }

    // Hide loading state
    function hideChartLoading(type) {
        const loadingDiv = document.getElementById(type + 'Loading');
        if (loadingDiv) {
            loadingDiv.remove();
        }
    }

    // Show error state
    function showChartError(type) {
        const chartId = type + 'Chart';
        const canvas = document.getElementById(chartId);
        const container = canvas.parentElement;
        
        const errorDiv = document.createElement('div');
        errorDiv.style.cssText = `
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 0.5rem;
        `;
        errorDiv.innerHTML = `
            <div style="text-align: center; color: #ef4444;">
                <div style="font-size: 2rem; margin-bottom: 0.5rem;">⚠️</div>
                <p style="font-size: 0.875rem;">Gagal memuat data</p>
            </div>
        `;
        
        container.appendChild(errorDiv);
    }

    // Filter handlers
    function setupFilterButtons(containerId, chartType) {
        const container = document.getElementById(containerId);
        const buttons = container.querySelectorAll('.filter-btn');
        const customRange = document.getElementById(chartType + 'CustomRange');

        buttons.forEach(btn => {
            btn.addEventListener('click', function() {
                buttons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const period = this.dataset.period;
                
                if (period === 'custom') {
                    customRange.style.display = 'flex';
                } else {
                    customRange.style.display = 'none';
                    fetchChartData(chartType, period);
                }
            });
        });
    }

    // Apply custom filters
    function applyRevenueFilter() {
        const startDate = document.getElementById('revenueStartDate').value;
        const endDate = document.getElementById('revenueEndDate').value;
        
        if (!startDate || !endDate) {
            alert('Silakan pilih tanggal mulai dan akhir');
            return;
        }
        
        if (new Date(startDate) > new Date(endDate)) {
            alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
            return;
        }
        
        fetchChartData('revenue', 'custom', startDate, endDate);
    }

    function applyServiceFilter() {
        const startDate = document.getElementById('serviceStartDate').value;
        const endDate = document.getElementById('serviceEndDate').value;
        
        if (!startDate || !endDate) {
            alert('Silakan pilih tanggal mulai dan akhir');
            return;
        }
        
        if (new Date(startDate) > new Date(endDate)) {
            alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
            return;
        }
        
        fetchChartData('service', 'custom', startDate, endDate);
    }

    function applyPaymentFilter() {
        const startDate = document.getElementById('paymentStartDate').value;
        const endDate = document.getElementById('paymentEndDate').value;
        
        if (!startDate || !endDate) {
            alert('Silakan pilih tanggal mulai dan akhir');
            return;
        }
        
        if (new Date(startDate) > new Date(endDate)) {
            alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
            return;
        }
        
        fetchChartData('payment', 'custom', startDate, endDate);
    }

    // Initialize on page load - LOAD VIA AJAX
    document.addEventListener('DOMContentLoaded', function() {
        // Setup filter buttons
        setupFilterButtons('revenuePeriodButtons', 'revenue');
        setupFilterButtons('servicePeriodButtons', 'service');
        setupFilterButtons('paymentPeriodButtons', 'payment');

        // Load all charts via AJAX with default period "today"
        console.log('📊 Loading chart data via AJAX...');
        
        // Load charts sequentially to avoid overwhelming server
        fetchChartData('revenue', 'today').then(() => {
            return fetchChartData('service', 'today');
        }).then(() => {
            return fetchChartData('payment', 'today');
        }).then(() => {
            console.log('✅ All charts loaded successfully');
        }).catch(error => {
            console.error('❌ Error loading charts:', error);
        });
    });
</script>
@endsection