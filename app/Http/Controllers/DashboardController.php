<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Transaction;
use App\Models\User;
use App\Services\DashboardService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected $dashboardService;

    /**
     * Constructor - Check access permission
     */
    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;

        $this->middleware(function ($request, $next) {
            // Teknisi tidak bisa akses dashboard, redirect ke transaksi
            if (Auth::check() && Auth::user()->isTeknisi()) {
                return redirect()->route('transactions.index')
                    ->with('info', 'Anda akan diarahkan ke halaman Transaksi.');
            }

            // Cek apakah user bisa akses dashboard (pemilik & kasir)
            if (Auth::check() && ! Auth::user()->canAccessDashboard()) {
                abort(403, 'Anda tidak memiliki akses ke dashboard.');
            }

            return $next($request);
        });
    }

    public function index()
    {
        $userRole = Auth::user()->peran;

        // Get stats dengan caching
        $stats = $this->dashboardService->getDashboardStats($userRole);

        // Get recent transactions dengan caching
        $recentTransactions = $this->dashboardService->getRecentTransactions();

        // Default chart data untuk "today" - akan di-load via AJAX
        $revenueData = ['labels' => [], 'values' => []];
        $serviceData = ['labels' => [], 'values' => []];
        $paymentData = ['labels' => [], 'values' => []];

        // Get profil usaha untuk telegram status (cache 1 jam)
        $profil = Cache::remember('profile_data', 3600, function () {
            return Profile::first();
        });

        return view('dashboard.index', array_merge($stats, [
            'recentTransactions' => $recentTransactions,
            'revenueData' => $revenueData,
            'serviceData' => $serviceData,
            'paymentData' => $paymentData,
            'profil' => $profil,
            'userRole' => $userRole,
        ]));
    }

    /**
     * API endpoint untuk get chart data
     */
    public function getChartData(Request $request)
    {
        // Check permission
        if (! Auth::user()->canAccessDashboard()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $type = $request->input('type');
        $period = $request->input('period', 'today');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $data = [];

        switch ($type) {
            case 'revenue':
                $data = $this->getRevenueData($period, $startDate, $endDate);
                break;
            case 'service':
                $data = $this->getServiceData($period, $startDate, $endDate);
                break;
            case 'payment':
                $data = $this->getPaymentData($period, $startDate, $endDate);
                break;
        }

        return response()->json($data);
    }

    /**
     * Get revenue data based on period (dengan caching)
     */
    private function getRevenueData($period, $startDate = null, $endDate = null)
    {
        // Create cache key berdasarkan parameter
        $cacheKey = "revenue_data_{$period}_".($startDate ?? '').'_'.($endDate ?? '').'_'.Carbon::today()->format('Y-m-d');

        return Cache::remember($cacheKey, 600, function () use ($period, $startDate, $endDate) {
            $labels = [];
            $values = [];

            if ($period === 'today') {
                // Hari ini per jam (0-23) - OPTIMIZED
                $today = Carbon::today();

                // Query sekali untuk semua jam
                $hourlyRevenue = Transaction::select(
                    DB::raw('HOUR(tanggal_transaksi) as hour'),
                    DB::raw('SUM(jumlah_dibayar) as total')
                )
                    ->whereDate('tanggal_transaksi', $today)
                    ->groupBy('hour')
                    ->pluck('total', 'hour');

                for ($hour = 0; $hour < 24; $hour++) {
                    $labels[] = str_pad($hour, 2, '0', STR_PAD_LEFT).':00';
                    $values[] = (float) ($hourlyRevenue[$hour] ?? 0);
                }
            } elseif ($period === 'custom' && $startDate && $endDate) {
                // Custom date range - OPTIMIZED
                $start = Carbon::parse($startDate);
                $end = Carbon::parse($endDate);
                $days = $start->diffInDays($end) + 1;

                // Batasi maksimal 31 hari
                if ($days > 31) {
                    $days = 31;
                    $end = $start->copy()->addDays(30);
                }

                // Query sekali untuk semua tanggal
                $dailyRevenue = Transaction::select(
                    DB::raw('DATE(tanggal_transaksi) as date'),
                    DB::raw('SUM(jumlah_dibayar) as total')
                )
                    ->whereBetween('tanggal_transaksi', [$start, $end])
                    ->groupBy('date')
                    ->pluck('total', 'date');

                for ($i = 0; $i < $days; $i++) {
                    $date = $start->copy()->addDays($i);
                    $dateKey = $date->format('Y-m-d');
                    $labels[] = $date->format('d M');
                    $values[] = (float) ($dailyRevenue[$dateKey] ?? 0);
                }
            } elseif ($period === '7days') {
                // Last 7 days - OPTIMIZED
                $startDate = Carbon::today()->subDays(6);
                $endDate = Carbon::today();

                $dailyRevenue = Transaction::select(
                    DB::raw('DATE(tanggal_transaksi) as date'),
                    DB::raw('SUM(jumlah_dibayar) as total')
                )
                    ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
                    ->groupBy('date')
                    ->pluck('total', 'date');

                for ($i = 6; $i >= 0; $i--) {
                    $date = Carbon::today()->subDays($i);
                    $dateKey = $date->format('Y-m-d');
                    $labels[] = $date->format('d M');
                    $values[] = (float) ($dailyRevenue[$dateKey] ?? 0);
                }
            } elseif ($period === 'week') {
                // Current week - OPTIMIZED
                $startOfWeek = Carbon::now()->startOfWeek();
                $endOfWeek = Carbon::now()->endOfWeek();

                $dailyRevenue = Transaction::select(
                    DB::raw('DATE(tanggal_transaksi) as date'),
                    DB::raw('SUM(total_harga) as total')
                )
                    ->whereBetween('tanggal_transaksi', [$startOfWeek, $endOfWeek])
                    ->groupBy('date')
                    ->pluck('total', 'date');

                for ($i = 0; $i < 7; $i++) {
                    $date = $startOfWeek->copy()->addDays($i);
                    $dateKey = $date->format('Y-m-d');
                    $labels[] = $date->format('D d');
                    $values[] = (float) ($dailyRevenue[$dateKey] ?? 0);
                }
            } elseif ($period === 'month') {
                // Current month per week - OPTIMIZED
                $startOfMonth = Carbon::now()->startOfMonth();
                $endOfMonth = Carbon::now()->endOfMonth();

                $currentWeek = $startOfMonth->copy();
                $weekNumber = 1;

                while ($currentWeek->lte($endOfMonth)) {
                    $weekEnd = $currentWeek->copy()->endOfWeek();
                    if ($weekEnd->gt($endOfMonth)) {
                        $weekEnd = $endOfMonth->copy();
                    }

                    $labels[] = "Week {$weekNumber}";

                    $revenue = Transaction::whereBetween('tanggal_transaksi', [
                        $currentWeek->format('Y-m-d 00:00:00'),
                        $weekEnd->format('Y-m-d 23:59:59'),
                    ])->sum('total_harga');

                    $values[] = (float) $revenue;

                    $currentWeek->addWeek();
                    $weekNumber++;

                    if ($weekNumber > 5) {
                        break;
                    }
                }
            } elseif ($period === 'year') {
                // Current year - OPTIMIZED
                $monthlyRevenue = Transaction::select(
                    DB::raw('MONTH(tanggal_transaksi) as month'),
                    DB::raw('SUM(total_harga) as total')
                )
                    ->whereYear('tanggal_transaksi', Carbon::now()->year)
                    ->groupBy('month')
                    ->pluck('total', 'month');

                for ($i = 1; $i <= 12; $i++) {
                    $labels[] = Carbon::create()->month($i)->format('M');
                    $values[] = (float) ($monthlyRevenue[$i] ?? 0);
                }
            }

            return [
                'labels' => $labels,
                'values' => $values,
            ];
        });
    }

    /**
     * Get service distribution data (dengan caching)
     */
    private function getServiceData($period, $startDate = null, $endDate = null)
    {
        $cacheKey = "service_data_{$period}_".($startDate ?? '').'_'.($endDate ?? '').'_'.Carbon::today()->format('Y-m-d');

        return Cache::remember($cacheKey, 600, function () use ($period, $startDate, $endDate) {
            $query = Transaction::select('nama_layanan', DB::raw('count(*) as total'));

            if ($period === 'today') {
                $query->whereDate('tanggal_transaksi', Carbon::today());
            } elseif ($period === 'custom' && $startDate && $endDate) {
                $query->whereBetween('tanggal_transaksi', [$startDate, $endDate]);
            } elseif ($period === 'week') {
                $query->whereBetween('tanggal_transaksi', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek(),
                ]);
            } elseif ($period === 'month') {
                $query->whereMonth('tanggal_transaksi', Carbon::now()->month)
                    ->whereYear('tanggal_transaksi', Carbon::now()->year);
            } elseif ($period === 'year') {
                $query->whereYear('tanggal_transaksi', Carbon::now()->year);
            }

            $services = $query->groupBy('nama_layanan')
                ->orderBy('total', 'desc')
                ->limit(5)
                ->get();

            if ($services->isEmpty()) {
                return [
                    'labels' => ['Belum ada data'],
                    'values' => [0],
                ];
            }

            return [
                'labels' => $services->pluck('nama_layanan')->toArray(),
                'values' => $services->pluck('total')->toArray(),
            ];
        });
    }

    /**
     * Get payment method data (dengan caching)
     */
    private function getPaymentData($period, $startDate = null, $endDate = null)
    {
        $cacheKey = "payment_data_{$period}_".($startDate ?? '').'_'.($endDate ?? '').'_'.Carbon::today()->format('Y-m-d');

        return Cache::remember($cacheKey, 600, function () use ($period, $startDate, $endDate) {
            $query = Transaction::select('metode_pembayaran', DB::raw('sum(total_harga) as total'));

            if ($period === 'today') {
                $query->whereDate('tanggal_transaksi', Carbon::today());
            } elseif ($period === 'custom' && $startDate && $endDate) {
                $query->whereBetween('tanggal_transaksi', [$startDate, $endDate]);
            } elseif ($period === 'week') {
                $query->whereBetween('tanggal_transaksi', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek(),
                ]);
            } elseif ($period === 'month') {
                $query->whereMonth('tanggal_transaksi', Carbon::now()->month)
                    ->whereYear('tanggal_transaksi', Carbon::now()->year);
            } elseif ($period === 'year') {
                $query->whereYear('tanggal_transaksi', Carbon::now()->year);
            }

            $payments = $query->groupBy('metode_pembayaran')->get();

            $labels = [];
            $values = [];

            foreach ($payments->take(4) as $payment) {
                $labels[] = ucfirst(str_replace('_', ' ', $payment->metode_pembayaran));
                $values[] = (float) $payment->total;
            }

            if (empty($labels)) {
                return [
                    'labels' => ['Belum ada data'],
                    'values' => [0],
                ];
            }

            return [
                'labels' => $labels,
                'values' => $values,
            ];
        });
    }
}
