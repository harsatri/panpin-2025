<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    /**
     * Get dashboard stats dengan caching
     */
    public function getDashboardStats($userRole)
    {
        $cacheKey = "dashboard_stats_{$userRole}_".Carbon::today()->format('Y-m-d');

        return Cache::remember($cacheKey, 300, function () use ($userRole) {
            $today = Carbon::today();

            // Query sekali untuk hari ini
            $todayTransactions = Transaction::select('jumlah_dibayar', 'status_pekerjaan')
                ->whereDate('tanggal_transaksi', $today)
                ->get();

            $stats = [
                'todayRevenue' => $todayTransactions->sum('jumlah_dibayar'),
                'todayTransactions' => $todayTransactions->count(),
                'inProgress' => Transaction::where('status_pekerjaan', 'proses')->count(),
            ];

            // Data tambahan untuk pemilik
            if ($userRole === 'pemilik') {
                $stats['additionalStats'] = [
                    'total_users' => User::count(),
                    'total_kasir' => User::where('peran', 'kasir')->count(),
                    'total_teknisi' => User::where('peran', 'teknisi')->count(),
                    'monthly_revenue' => Transaction::whereMonth('tanggal_transaksi', Carbon::now()->month)
                        ->whereYear('tanggal_transaksi', Carbon::now()->year)
                        ->sum('total_harga'),
                    'yearly_revenue' => Transaction::whereYear('tanggal_transaksi', Carbon::now()->year)
                        ->sum('total_harga'),
                ];
            }

            return $stats;
        });
    }

    /**
     * Get recent transactions dengan caching
     * Updated dengan kolom yang sesuai dari tabel transaction
     */
    public function getRecentTransactions()
    {
        $cacheKey = 'recent_transactions_'.Carbon::today()->format('Y-m-d');

        return Cache::remember($cacheKey, 300, function () {
            return Transaction::select(
                'id',
                'id_transaksi',
                'tanggal_transaksi',
                'nama_pelanggan',
                'nomor_whatsapp',
                'nama_layanan',
                'item',
                'jumlah_item',
                'total_harga',
                'jumlah_dibayar',
                'status_pekerjaan'
            )
                ->whereDate('tanggal_transaksi', Carbon::today())
                ->orderBy('tanggal_transaksi', 'desc')
                ->limit(10)
                ->get();
        });
    }

    /**
     * Clear cache dashboard
     */
    public function clearCache($date = null)
    {
        $date = $date ?? Carbon::today()->format('Y-m-d');

        Cache::forget("dashboard_stats_pemilik_{$date}");
        Cache::forget("dashboard_stats_kasir_{$date}");
        Cache::forget("recent_transactions_{$date}");

        // Clear chart caches
        Cache::forget("revenue_data_today_{$date}");
        Cache::forget("service_data_today_{$date}");
        Cache::forget("payment_data_today_{$date}");
    }
}
