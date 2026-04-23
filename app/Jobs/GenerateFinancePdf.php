<?php

namespace App\Jobs;

use App\Models\Media;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class GenerateFinancePdf implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public array $params;
    public int $userId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $userId, array $params = [])
    {
        $this->userId = $userId;
        $this->params = $params;
        $this->onQueue('exports');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $tanggalMulai = isset($this->params['tanggal_mulai']) && $this->params['tanggal_mulai']
            ? Carbon::parse($this->params['tanggal_mulai'])->startOfDay()
            : null;

        $tanggalAkhir = isset($this->params['tanggal_akhir']) && $this->params['tanggal_akhir']
            ? Carbon::parse($this->params['tanggal_akhir'])->endOfDay()
            : null;

        $query = Transaction::query();

        if ($tanggalMulai && $tanggalAkhir) {
            $query->whereBetween('tanggal_transaksi', [$tanggalMulai, $tanggalAkhir]);
        } elseif ($tanggalMulai) {
            $query->where('tanggal_transaksi', '>=', $tanggalMulai);
        } elseif ($tanggalAkhir) {
            $query->where('tanggal_transaksi', '<=', $tanggalAkhir);
        }

        if (! empty($this->params['search'])) {
            $search = $this->params['search'];
            $query->where(function ($q) use ($search) {
                $q->where('id_transaksi', 'like', "%{$search}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$search}%")
                    ->orWhere('nama_layanan', 'like', "%{$search}%")
                    ->orWhere('item', 'like', "%{$search}%");
            });
        }

        $transactions = $query->with(['kasir:id,name', 'items'])->orderBy('tanggal_transaksi', 'desc')->get();

        $summary = [
            'total_transaction' => $transactions->count(),
            'total_pendapatan' => $transactions->sum('jumlah_dibayar'),
            'total_piutang' => $transactions->sum('sisa_pembayaran'),
            'total_keseluruhan' => $transactions->sum('total_harga'),
        ];

        $html = view('finances.pdf.transactions', [
            'transactions' => $transactions,
            'tanggalMulai' => $tanggalMulai,
            'tanggalAkhir' => $tanggalAkhir,
            'summary' => $summary,
        ])->render();

        $filename = 'laporan_rincian_transaksi_'.now()->format('Ymd_His').'.pdf';
        $relativePath = 'finances/'.$filename;
        $fullPath = storage_path('app/private/'.$relativePath);

        if (! is_dir(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }

        if (class_exists('Barryvdh\\DomPDF\\Facade\\Pdf')) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)->setPaper('A4', 'landscape');
            $pdf->save($fullPath);
        } elseif (class_exists('Dompdf\\Dompdf')) {
            $dompdf = new \Dompdf\Dompdf(['isRemoteEnabled' => true]);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            file_put_contents($fullPath, $dompdf->output());
        } else {
            // No PDF lib - write an empty placeholder and bail
            file_put_contents($fullPath, "PDF library not installed\n");
        }

        $checksum = hash('sha256', file_get_contents($fullPath));

        // Store in Media table for audit and later download
        Media::create([
            'mediable_id' => $this->userId,
            'mediable_type' => User::class,
            'collection' => 'finance_export',
            'filename' => $filename,
            'original_name' => $filename,
            'mime_type' => 'application/pdf',
            'size' => filesize($fullPath),
            'disk' => 'local',
            'path' => $relativePath,
            'visibility' => 'private',
            'checksum' => $checksum,
            'uploaded_by' => $this->userId,
            'uploaded_at' => now(),
        ]);
    }
}
