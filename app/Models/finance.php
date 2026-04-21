<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class finance extends Model
{
    protected $table = 'finance';

    protected $fillable = [
        'periode_laporan',
        'tanggal_mulai',
        'tanggal_akhir',
        'total_transaksi',
        'total_pendapatan',
        'total_diskon',
        'pendapatan_bersih',
        'jumlah_pelanggan',
        'tunai',
        'transfer',
        'qris',
        'e_wallet',
        'jumlah_cuci',
        'jumlah_repaint',
        'jumlah_repair',
        'created_by',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_akhir' => 'date',
        'total_pendapatan' => 'decimal:2',
        'total_diskon' => 'decimal:2',
        'pendapatan_bersih' => 'decimal:2',
        'tunai' => 'decimal:2',
        'transfer' => 'decimal:2',
        'qris' => 'decimal:2',
        'e_wallet' => 'decimal:2',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all media (exports, reports) associated with this finance record
     * Phase 3.3 - Finance Export Upload
     */
    public function media()
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    /**
     * Get finance exports (CSV, PDF, XLSX)
     */
    public function exports()
    {
        return $this->media()->collection('finance_export');
    }

    public static function generateLaporan($periodeType, $tanggalMulai, $tanggalAkhir, $userId)
    {
        $transaksi = transaction::whereBetween('tanggal_transaksi', [$tanggalMulai, $tanggalAkhir])->get();

        return self::create([
            'periode_laporan' => $periodeType,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_akhir' => $tanggalAkhir,
            'total_transaksi' => $transaksi->count(),
            'total_pendapatan' => $transaksi->sum('total_harga'),
            'total_diskon' => $transaksi->sum('diskon'),
            'pendapatan_bersih' => $transaksi->sum('total_harga') - $transaksi->sum('diskon'),
            'jumlah_pelanggan' => $transaksi->unique('nama_pelanggan')->count(),
            'tunai' => $transaksi->where('metode_pembayaran', 'tunai')->sum('total_harga'),
            'transfer' => $transaksi->where('metode_pembayaran', 'transfer')->sum('total_harga'),
            'qris' => $transaksi->where('metode_pembayaran', 'qris')->sum('total_harga'),
            'e_wallet' => $transaksi->where('metode_pembayaran', 'e-wallet')->sum('total_harga'),
            'jumlah_cuci' => $transaksi->where('jenis_layanan', 'cuci')->count(),
            'jumlah_repaint' => $transaksi->where('jenis_layanan', 'repaint')->count(),
            'jumlah_repair' => $transaksi->where('jenis_layanan', 'repair')->count(),
            'created_by' => $userId,
        ]);
    }
}
