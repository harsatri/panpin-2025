<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use App\Models\Media;
use App\Models\Profile;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Response;

class FinanceController extends Controller
{
    /**
     * Display a listing of the resource.
     * ⚡ ULTRA OPTIMIZED VERSION
     */
    public function index(Request $request)
    {
        $periode = $request->get('periode', 'bulanan');
        $search = $request->get('search', '');

        // Set default date range
        switch ($periode) {
            case 'harian':
                $tanggalMulai = Carbon::today()->startOfDay();
                $tanggalAkhir = Carbon::today()->endOfDay();
                break;
            case 'mingguan':
                $tanggalMulai = Carbon::now()->startOfWeek();
                $tanggalAkhir = Carbon::now()->endOfWeek();
                break;
            case 'bulanan':
                $tanggalMulai = Carbon::now()->startOfMonth();
                $tanggalAkhir = Carbon::now()->endOfMonth();
                break;
            case 'tahunan':
                $tanggalMulai = Carbon::now()->startOfYear();
                $tanggalAkhir = Carbon::now()->endOfYear();
                break;
            case 'custom':
                $tanggalMulai = $request->get('tanggal_mulai')
                    ? Carbon::parse($request->get('tanggal_mulai'))->startOfDay()
                    : Carbon::today()->startOfDay();
                $tanggalAkhir = $request->get('tanggal_akhir')
                    ? Carbon::parse($request->get('tanggal_akhir'))->endOfDay()
                    : Carbon::today()->endOfDay();
                break;
            default:
                $tanggalMulai = Carbon::now()->startOfMonth();
                $tanggalAkhir = Carbon::now()->endOfMonth();
        }

        // ⚡ CACHE KEY - Unique per periode dan search
        $cacheKey = "finance_data_{$periode}_{$tanggalMulai->format('Ymd')}_{$tanggalAkhir->format('Ymd')}_".md5($search);

        // ⚡ CACHE untuk 5 menit (300 detik)
        $data = Cache::remember($cacheKey, 300, function () use ($tanggalMulai, $tanggalAkhir, $search) {

            // ⚡ SINGLE MEGA QUERY - Ambil semua data sekaligus dengan aggregate
            $baseQuery = Transaction::query()
                ->select([
                    'id', 'id_transaksi', 'tanggal_transaksi',
                    'nama_pelanggan', 'nomor_whatsapp',
                    'item', 'warna', 'nama_layanan',
                    'total_harga', 'jumlah_dibayar', 'sisa_pembayaran',
                    'metode_pembayaran', 'status_pembayaran',
                    'id_kasir',
                ])
                ->whereBetween('tanggal_transaksi', [$tanggalMulai, $tanggalAkhir]);

            // Apply search filter
            if ($search) {
                $keyword = strtolower($search);

                $baseQuery->where(function ($query) use ($keyword) {
                    $query->where('id_transaksi', 'like', "%{$keyword}%")
                        ->orWhere('nama_pelanggan', 'like', "%{$keyword}%")
                        ->orWhere('nama_layanan', 'like', "%{$keyword}%")
                        ->orWhere('item', 'like', "%{$keyword}%")
                        ->orWhere('nomor_whatsapp', 'like', "%{$keyword}%");

                    // Filter by payment method
                    if (in_array($keyword, ['tunai', 'transfer', 'qris', 'e-wallet', 'ewallet'])) {
                        $query->orWhere('metode_pembayaran', str_replace('ewallet', 'e-wallet', $keyword));
                    }

                    // Filter by status
                    if (in_array($keyword, ['belum bayar', 'piutang', 'belum', 'hutang'])) {
                        $query->orWhere('sisa_pembayaran', '>', 0);
                    }

                    if ($keyword === 'lunas') {
                        $query->orWhere('sisa_pembayaran', '=', 0);
                    }

                    if (in_array($keyword, ['dp', 'dp 50', 'dp 30'])) {
                        $query->orWhere('status_pembayaran', 'like', 'dp_%');
                    }
                });
            }

            // ⚡ EAGER LOAD dengan select specific columns
            $transactions = $baseQuery
                ->with([
                    'kasir:id,name',
                    'items' => function ($query) {
                        $query->select('id', 'transaction_id', 'nama_barang', 'warna', 'jenis_layanan', 'qty', 'subtotal');
                    },
                ])
                ->orderBy('tanggal_transaksi', 'desc')
                ->limit(100) // Limit untuk performa
                ->get();

            // ⚡ CALCULATE SUMMARY dalam satu pass
            $summary = [
                'total_transaction' => $transactions->count(),
                'total_pendapatan' => $transactions->sum('jumlah_dibayar'),
                'total_piutang' => $transactions->sum('sisa_pembayaran'),
                'total_keseluruhan' => $transactions->sum('total_harga'),

                // Unique customers
                'jumlah_pelanggan' => $transactions->unique(function ($t) {
                    return strtolower(trim($t->nama_pelanggan)).'|'.preg_replace('/[^0-9]/', '', $t->nomor_whatsapp);
                })->count(),

                // Group by payment method
                'tunai' => $transactions->where('metode_pembayaran', 'tunai')->sum('jumlah_dibayar'),
                'transfer' => $transactions->where('metode_pembayaran', 'transfer')->sum('jumlah_dibayar'),
                'qris' => $transactions->where('metode_pembayaran', 'qris')->sum('jumlah_dibayar'),
                'e_wallet' => $transactions->where('metode_pembayaran', 'e-wallet')->sum('jumlah_dibayar'),

                // Status breakdown
                'jumlah_lunas' => $transactions->where('sisa_pembayaran', 0)->count(),
                'jumlah_belum_lunas' => $transactions->where('sisa_pembayaran', '>', 0)->count(),
                'jumlah_dp' => $transactions->where('jumlah_dibayar', '>', 0)
                    ->where('sisa_pembayaran', '>', 0)
                    ->count(),
            ];

            return compact('transactions', 'summary');
        });

        $transaction = $data['transactions'];
        $summary = $data['summary'];

        // ⚡ LAZY LOAD layanan populer (di-cache terpisah)
        $layananCacheKey = "finance_layanan_{$periode}_{$tanggalMulai->format('Ymd')}_{$tanggalAkhir->format('Ymd')}";
        $summary['layanan_populer'] = Cache::remember($layananCacheKey, 600, function () use ($transaction) {
            return $this->getLayananPopuler($transaction);
        });

        // ⚡ CACHE Profile (jarang berubah)
        $profil = Cache::remember('profile_data', 3600, function () {
            return Profile::first();
        });

        return view('finances.index', compact(
            'summary',
            'transaction',
            'periode',
            'tanggalMulai',
            'tanggalAkhir',
            'profil',
            'search'
        ));
    }

    /**
     * Get popular services from transactions
     * ⚡ OPTIMIZED VERSION
     */
    private function getLayananPopuler($transactions)
    {
        $layanan = [];

        foreach ($transactions as $transaction) {
            if ($transaction->items && $transaction->items->count() > 0) {
                foreach ($transaction->items as $item) {
                    $namaLayanan = $item->jenis_layanan;

                    if (! isset($layanan[$namaLayanan])) {
                        $layanan[$namaLayanan] = [
                            'jumlah' => 0,
                            'total_pendapatan' => 0,
                        ];
                    }

                    $layanan[$namaLayanan]['jumlah']++;
                    $layanan[$namaLayanan]['total_pendapatan'] += $item->subtotal ?? 0;
                }
            } else {
                $namaLayanan = $transaction->nama_layanan;

                if ($namaLayanan) {
                    if (! isset($layanan[$namaLayanan])) {
                        $layanan[$namaLayanan] = [
                            'jumlah' => 0,
                            'total_pendapatan' => 0,
                        ];
                    }

                    $layanan[$namaLayanan]['jumlah']++;
                    $layanan[$namaLayanan]['total_pendapatan'] += $transaction->total_harga;
                }
            }
        }

        $result = collect($layanan)->map(function ($data, $nama) {
            return [
                'nama' => $nama,
                'jumlah' => $data['jumlah'],
                'total_pendapatan' => $data['total_pendapatan'],
            ];
        })->sortByDesc('jumlah')->take(10)->values()->toArray();

        return $result;
    }

    /**
     * Generate and store report
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'periode' => 'required|in:harian,mingguan,bulanan,tahunan,custom',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $laporan = Finance::generateLaporan(
            $validated['periode'],
            $validated['tanggal_mulai'],
            $validated['tanggal_akhir'],
            Auth::id()
        );

        return redirect()->route('dashboard')
            ->with('success', 'Laporan berhasil dibuat');
    }

    /**
     * ⚡ NEW: Clear cache manually
     */
    public function clearCache()
    {
        Cache::flush();

        return redirect()->route('finances.index')
            ->with('success', 'Cache berhasil dibersihkan');
    }

    /**
     * Get finance summary (daily/monthly/yearly)
     *
     * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
     */
    public function summary(Request $request)
    {
        $period = $request->get('period', 'daily'); // daily, monthly, yearly

        $query = Transaction::query();

        // Filter by period
        match ($period) {
            'daily' => $query->whereDate('tanggal_transaksi', now()),
            'monthly' => $query->whereYear('tanggal_transaksi', now()->year)
                ->whereMonth('tanggal_transaksi', now()->month),
            'yearly' => $query->whereYear('tanggal_transaksi', now()->year),
            default => null,
        };

        $summary = [
            'total_transaksi' => $query->count(),
            'total_pendapatan' => (float) $query->sum('total_harga'),
            'total_dibayar' => (float) $query->sum('jumlah_dibayar'),
            'total_kurang' => (float) $query->sum('sisa_pembayaran'),
            'status_breakdown' => $query->groupBy('status_pekerjaan')
                ->selectRaw('status_pekerjaan, COUNT(*) as count')
                ->pluck('count', 'status_pekerjaan'),
            'period' => $period,
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $summary,
            ]);
        }

        return view('finances.summary', $summary);
    }

    /**
     * Generate financial report (pemilik only)
     * Route protected by middleware('role:pemilik')
     */
    public function report(Request $request)
    {
        $periode = $request->get('periode', 'bulanan');
        $data = $this->index($request);

        return view('finances.report', compact('data', 'periode'));
    }

    /**
     * Generate and download CSV export
     * Phase 3.3 - Finance Export Upload
     */
    public function export(Request $request)
    {
        if (! Auth::user() || (! Auth::user()->isPemilik() && ! Auth::user()->isKasir())) {
            abort(403, 'Hanya pemilik atau kasir yang dapat mengeksport data keuangan.');
        }

        $periode = $request->get('periode', 'bulanan');
        $format = $request->get('format', 'csv'); // csv, pdf (future)

        // Validate format
        if (! in_array($format, ['csv', 'pdf', 'xlsx'])) {
            $format = 'csv';
        }

        try {
            // For PDF format, generate synchronously and return the file immediately
            if ($format === 'pdf') {
                $result = $this->generatePdfExport($request, $periode);
                return $this->storeAndDownloadExport($result, 'pdf', $periode);
            }

            // Generate export based on format (sync for csv/xlsx)
            $result = match ($format) {
                'csv' => $this->generateCsvExport($request, $periode),
                'xlsx' => $this->generateXlsxExport($request, $periode),
                default => $this->generateCsvExport($request, $periode),
            };

            // Store in Media + return file (sync)
            return $this->storeAndDownloadExport($result, $format, $periode);

        } catch (\Exception $e) {
            return redirect()->route('dashboard')
                ->with('error', 'Gagal membuat export: '.$e->getMessage());
        }
    }

    /**
     * Generate CSV export content
     */
    private function generateCsvExport(Request $request, string $periode): array
    {
        $data = $this->getFinanceData($request);
        $transactions = $data['transactions'] ?? collect();
        $summary = $data['summary'] ?? [];

        // Create temporary CSV
        $filename = 'laporan_keuangan_'.now()->format('Ymd_His').'.csv';
        $filepath = storage_path('app/private/finances/'.$filename);

        // Ensure directory exists
        if (! is_dir(dirname($filepath))) {
            mkdir(dirname($filepath), 0755, true);
        }

        $file = fopen($filepath, 'w');

        // Set UTF-8 BOM for Excel compatibility
        fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

        // Header: Company Info
        fputcsv($file, ['LAPORAN KEUANGAN - '.strtoupper($periode)], ';');
        fputcsv($file, ['Tanggal Export: '.now()->format('d-m-Y H:i:s')], ';');
        fputcsv($file, [''], ';');

        // Summary Section
        fputcsv($file, ['RINGKASAN KEUANGAN'], ';');
        fputcsv($file, ['Metrik', 'Nilai'], ';');
        fputcsv($file, ['Total Transaksi', $summary['total_transaction'] ?? 0], ';');
        fputcsv($file, ['Total Pendapatan', 'Rp '.number_format($summary['total_pendapatan'] ?? 0, 0, ',', '.')], ';');
        fputcsv($file, ['Total Piutang', 'Rp '.number_format($summary['total_piutang'] ?? 0, 0, ',', '.')], ';');
        fputcsv($file, ['Total Keseluruhan', 'Rp '.number_format($summary['total_keseluruhan'] ?? 0, 0, ',', '.')], ';');
        fputcsv($file, ['Jumlah Pelanggan', $summary['jumlah_pelanggan'] ?? 0], ';');
        fputcsv($file, [''], ';');

        // Payment Method Breakdown
        fputcsv($file, ['BREAKDOWN METODE PEMBAYARAN'], ';');
        fputcsv($file, ['Metode', 'Jumlah'], ';');
        fputcsv($file, ['Tunai', 'Rp '.number_format($summary['tunai'] ?? 0, 0, ',', '.')], ';');
        fputcsv($file, ['Transfer', 'Rp '.number_format($summary['transfer'] ?? 0, 0, ',', '.')], ';');
        fputcsv($file, ['QRIS', 'Rp '.number_format($summary['qris'] ?? 0, 0, ',', '.')], ';');
        fputcsv($file, ['E-Wallet', 'Rp '.number_format($summary['e_wallet'] ?? 0, 0, ',', '.')], ';');
        fputcsv($file, [''], ';');

        // Status Breakdown
        fputcsv($file, ['BREAKDOWN STATUS PEMBAYARAN'], ';');
        fputcsv($file, ['Status', 'Jumlah'], ';');
        fputcsv($file, ['Lunas', $summary['jumlah_lunas'] ?? 0], ';');
        fputcsv($file, ['Belum Lunas', $summary['jumlah_belum_lunas'] ?? 0], ';');
        fputcsv($file, ['Cicilan (DP)', $summary['jumlah_dp'] ?? 0], ';');
        fputcsv($file, [''], ';');

        // Transaction Details
        fputcsv($file, ['DETAIL TRANSAKSI'], ';');
        fputcsv($file, [
            'ID Transaksi',
            'Tanggal',
            'Pelanggan',
            'Layanan',
            'Qty',
            'Total',
            'Dibayar',
            'Sisa',
            'Metode',
            'Status',
            'Kasir',
        ], ';');

        // Data rows
        foreach ($transactions as $txn) {
            fputcsv($file, [
                $txn->id_transaksi ?? '-',
                $txn->tanggal_transaksi?->format('d-m-Y H:i') ?? '-',
                $txn->nama_pelanggan ?? '-',
                $txn->nama_layanan ?? $txn->item ?? '-',
                $txn->jumlah_item ?? 0,
                number_format($txn->total_harga ?? 0, 0, ',', '.'),
                number_format($txn->jumlah_dibayar ?? 0, 0, ',', '.'),
                number_format($txn->sisa_pembayaran ?? 0, 0, ',', '.'),
                $txn->metode_pembayaran ?? '-',
                $txn->status_pembayaran ?? '-',
                $txn->kasir?->name ?? $txn->nama_kasir ?? '-',
            ], ';');
        }

        fputcsv($file, [''], ';');
        fputcsv($file, ['Generated by: PanPin Finance System', 'v1.0'], ';');

        fclose($file);

        // Calculate checksum from the stored file
        $checksum = hash('sha256', file_get_contents($filepath));

        return [
            'type' => 'csv',
            'filename' => $filename,
            'filepath' => $filepath,
            'mime_type' => 'text/csv',
            'size' => filesize($filepath),
            'checksum' => $checksum,
        ];
    }

    /**
     * Generate PDF export (placeholder for future implementation)
     */
    private function generatePdfExport(Request $request, string $periode): array
    {
        // Determine date range from request; if empty => export all
        $tanggalMulaiRaw = $request->get('tanggal_mulai');
        $tanggalAkhirRaw = $request->get('tanggal_akhir');

        $tanggalMulai = $tanggalMulaiRaw ? Carbon::parse($tanggalMulaiRaw)->startOfDay() : null;
        $tanggalAkhir = $tanggalAkhirRaw ? Carbon::parse($tanggalAkhirRaw)->endOfDay() : null;

        $query = Transaction::query();

        if ($tanggalMulai && $tanggalAkhir) {
            $query->whereBetween('tanggal_transaksi', [$tanggalMulai, $tanggalAkhir]);
        } elseif ($tanggalMulai) {
            $query->where('tanggal_transaksi', '>=', $tanggalMulai);
        } elseif ($tanggalAkhir) {
            $query->where('tanggal_transaksi', '<=', $tanggalAkhir);
        }

        // Optional search filter
        $search = $request->get('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id_transaksi', 'like', "%{$search}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$search}%")
                    ->orWhere('nama_layanan', 'like', "%{$search}%")
                    ->orWhere('item', 'like', "%{$search}%");
            });
        }

        $transactions = $query->with([
            'kasir:id,name',
            'items' => function ($q) {
                $q->select('id', 'transaction_id', 'nama_barang', 'warna', 'jenis_layanan', 'qty', 'subtotal');
            },
        ])->orderBy('tanggal_transaksi', 'desc')->get();

        $summary = [
            'total_transaction' => $transactions->count(),
            'total_pendapatan' => $transactions->sum('jumlah_dibayar'),
            'total_piutang' => $transactions->sum('sisa_pembayaran'),
            'total_keseluruhan' => $transactions->sum('total_harga'),
        ];

        // Render HTML from blade
        $html = view('finances.pdf.transactions', compact('transactions', 'tanggalMulai', 'tanggalAkhir', 'summary'))->render();

        $filename = 'laporan_rincian_transaksi_'.now()->format('Ymd_His').'.pdf';
        $filepath = storage_path('app/private/finances/'.$filename);
        if (! is_dir(dirname($filepath))) {
            mkdir(dirname($filepath), 0755, true);
        }

        // Prefer barryvdh/laravel-dompdf facade if available
        if (class_exists('Barryvdh\\DomPDF\\Facade\\Pdf')) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)->setPaper('A4', 'landscape');
            $pdf->save($filepath);

        } elseif (class_exists('Dompdf\\Dompdf')) {
            $dompdf = new \Dompdf\Dompdf(['isRemoteEnabled' => true]);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            file_put_contents($filepath, $dompdf->output());

        } else {
            throw new \Exception('Library PDF belum terinstall. Jalankan: composer require barryvdh/laravel-dompdf');
        }

        $checksum = hash('sha256', file_get_contents($filepath));

        return [
            'type' => 'pdf',
            'filename' => $filename,
            'filepath' => $filepath,
            'mime_type' => 'application/pdf',
            'size' => filesize($filepath),
            'checksum' => $checksum,
        ];
    }

    /**
     * Generate XLSX export (placeholder for future implementation)
     */
    private function generateXlsxExport(Request $request, string $periode): array
    {
        throw new \Exception('XLSX export akan diimplementasikan di fase berikutnya. Gunakan CSV terlebih dahulu.');
    }

    /**
     * Get aggregated finance data (helper)
     */
    private function getFinanceData(Request $request): array
    {
        $periode = $request->get('periode', 'bulanan');
        $search = $request->get('search', '');
        $tanggalMulai = $request->get('tanggal_mulai');
        $tanggalAkhir = $request->get('tanggal_akhir');

        // Set default date range
        switch ($periode) {
            case 'harian':
                $tanggalMulai = Carbon::today()->startOfDay();
                $tanggalAkhir = Carbon::today()->endOfDay();
                break;
            case 'mingguan':
                $tanggalMulai = Carbon::now()->startOfWeek();
                $tanggalAkhir = Carbon::now()->endOfWeek();
                break;
            case 'bulanan':
                $tanggalMulai = Carbon::now()->startOfMonth();
                $tanggalAkhir = Carbon::now()->endOfMonth();
                break;
            case 'tahunan':
                $tanggalMulai = Carbon::now()->startOfYear();
                $tanggalAkhir = Carbon::now()->endOfYear();
                break;
            case 'custom':
                $tanggalMulai = $request->get('tanggal_mulai')
                    ? Carbon::parse($request->get('tanggal_mulai'))->startOfDay()
                    : Carbon::today()->startOfDay();
                $tanggalAkhir = $request->get('tanggal_akhir')
                    ? Carbon::parse($request->get('tanggal_akhir'))->endOfDay()
                    : Carbon::today()->endOfDay();
                break;
            default:
                $tanggalMulai = Carbon::now()->startOfMonth();
                $tanggalAkhir = Carbon::now()->endOfMonth();
        }

        $cacheKey = "finance_data_{$periode}_{$tanggalMulai->format('Ymd')}_{$tanggalAkhir->format('Ymd')}";
        $data = Cache::remember($cacheKey, 600, function () use ($tanggalMulai, $tanggalAkhir, $search) {
            $baseQuery = Transaction::whereBetween('tanggal_transaksi', [$tanggalMulai, $tanggalAkhir]);

            if ($search) {
                $baseQuery->where(function ($query) use ($search) {
                    $keyword = strtolower($search);
                    $query->where('nama_pelanggan', 'like', "%{$keyword}%")
                        ->orWhere('id_transaksi', 'like', "%{$keyword}%")
                        ->orWhere('nama_layanan', 'like', "%{$keyword}%")
                        // Also match partial payment status
                        ->orWhere(function ($q) use ($keyword) {
                            if (in_array($keyword, ['dp', 'dp 50', 'dp 30'])) {
                                $q->orWhere('status_pembayaran', 'like', 'dp_%');
                            }
                        });
                });
            }

            // ⚡ EAGER LOAD dengan select specific columns
            $transactions = $baseQuery
                ->with([
                    'kasir:id,name',
                    'items' => function ($query) {
                        $query->select('id', 'transaction_id', 'nama_barang', 'warna', 'jenis_layanan', 'qty', 'subtotal');
                    },
                ])
                ->orderBy('tanggal_transaksi', 'desc')
                ->limit(100) // Limit untuk performa
                ->get();

            // ⚡ CALCULATE SUMMARY dalam satu pass
            $summary = [
                'total_transaction' => $transactions->count(),
                'total_pendapatan' => $transactions->sum('jumlah_dibayar'),
                'total_piutang' => $transactions->sum('sisa_pembayaran'),
                'total_keseluruhan' => $transactions->sum('total_harga'),

                // Unique customers
                'jumlah_pelanggan' => $transactions->unique(function ($t) {
                    return strtolower(trim($t->nama_pelanggan)).'|'.preg_replace('/[^0-9]/', '', $t->nomor_whatsapp);
                })->count(),

                // Group by payment method
                'tunai' => $transactions->where('metode_pembayaran', 'tunai')->sum('jumlah_dibayar'),
                'transfer' => $transactions->where('metode_pembayaran', 'transfer')->sum('jumlah_dibayar'),
                'qris' => $transactions->where('metode_pembayaran', 'qris')->sum('jumlah_dibayar'),
                'e_wallet' => $transactions->where('metode_pembayaran', 'e-wallet')->sum('jumlah_dibayar'),

                // Status breakdown
                'jumlah_lunas' => $transactions->where('sisa_pembayaran', 0)->count(),
                'jumlah_belum_lunas' => $transactions->where('sisa_pembayaran', '>', 0)->count(),
                'jumlah_dp' => $transactions->where('jumlah_dibayar', '>', 0)
                    ->where('sisa_pembayaran', '>', 0)
                    ->count(),
            ];

            return [
                'transactions' => $transactions,
                'summary' => $summary,
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_akhir' => $tanggalAkhir,
            ];
        });

        return $data;
    }

    /**
     * Store export media record and return download response
     */
    private function storeAndDownloadExport(array $exportFile, string $format, string $periode)
    {
        $collection = 'finance_export';
        $disk = 'local';
        $visibility = 'private';

        try {
            // Store export media record for audit trail
            Media::create([
                'mediable_id' => Auth::id(),
                'mediable_type' => User::class,
                'collection' => $collection,
                'filename' => $exportFile['filename'],
                'original_name' => $exportFile['filename'],
                'mime_type' => $exportFile['mime_type'],
                'size' => $exportFile['size'],
                'disk' => $disk,
                'path' => 'finances/'.$exportFile['filename'],
                'visibility' => $visibility,
                'checksum' => $exportFile['checksum'],
                'uploaded_by' => Auth::id(),
                'uploaded_at' => now(),
            ]);

            // Return file download
            return Response::download(
                $exportFile['filepath'],
                $exportFile['filename'],
                ['Content-Type' => $exportFile['mime_type']]
            );

        } catch (\Exception $e) {
            // Still download file even if Media record failed
            return Response::download(
                $exportFile['filepath'],
                $exportFile['filename'],
                ['Content-Type' => $exportFile['mime_type']]
            );
        }
    }
}
