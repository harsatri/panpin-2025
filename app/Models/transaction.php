<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transaction';

    protected $fillable = [
        'id_transaksi',
        'tanggal_transaksi',
        'nama_pelanggan',
        'nomor_whatsapp',
        'total_harga',
        'metode_pembayaran',
        'status_pembayaran',
        'jumlah_dibayar',
        'sisa_pembayaran',
        'status_pekerjaan', // 'proses', 'sebagian_selesai', 'semua_selesai'
        'id_kasir',
        'id_kasir_secondary',
        'nama_kasir',
        'catatan_khusus',
        'item',
        'warna',
        'id_layanan',
        'nama_layanan',
        'jenis_layanan',
        'jumlah_item',
        'harga_layanan',
        'diskon',
        'tanggal_estimasi_selesai',
        'tanggal_selesai',
        'tanggal_diambil',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'datetime',
        'tanggal_estimasi_selesai' => 'date',
        'tanggal_selesai' => 'datetime',
        'tanggal_diambil' => 'datetime',
        'harga_layanan' => 'decimal:2',
        'diskon' => 'decimal:2',
        'total_harga' => 'decimal:2',
        'jumlah_dibayar' => 'decimal:2',
        'sisa_pembayaran' => 'decimal:2',
        'jumlah_item' => 'integer',
    ];

    protected $attributes = [
        'warna' => '-',
        'item' => '-',
        'id_layanan' => null,
        'nama_layanan' => '-',
        'harga_layanan' => 0,
    ];

    // ========== RELATIONSHIPS ==========

    public function layanan()
    {
        return $this->belongsTo(Service::class, 'id_layanan');
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'id_kasir_secondary');
    }

    // Relationship ke Transaction Items (NEW)
    public function items()
    {
        return $this->hasMany(TransactionItem::class, 'transaction_id');
    }

    /**
     * Get all media (photos, invoices) associated with this transaction
     */
    public function media()
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    /**
     * Get transaction progress photos specifically
     */
    public function progressPhotos()
    {
        return $this->media()->collection('transaction_progress');
    }

    /**
     * Get transaction invoice PDFs
     */
    public function invoices()
    {
        return $this->media()->collection('invoice_pdf');
    }

    // ========== BOOT METHOD ==========

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaksi) {
            // Auto generate ID transaksi
            if (empty($transaksi->id_transaksi)) {
                $transaksi->id_transaksi = self::generateIdTransaksi();
            }

            // Auto calculate sisa pembayaran
            $transaksi->sisa_pembayaran = $transaksi->total_harga - ($transaksi->jumlah_dibayar ?? 0);
        });

        static::updating(function ($transaksi) {
            // Update sisa pembayaran
            $transaksi->sisa_pembayaran = $transaksi->total_harga - ($transaksi->jumlah_dibayar ?? 0);
        });
    }

    // ========== HELPER METHODS ==========

    public static function generateIdTransaksi()
    {
        $lastTransaction = self::orderBy('id', 'desc')->first();

        if ($lastTransaction) {
            $lastNumber = intval(substr($lastTransaction->id_transaksi, -3));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return 'TRX'.str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    // Hitung total item yang sudah selesai
    public function getCompletedItemsCountAttribute()
    {
        return $this->items()->where('status_item', 'done')->count();
    }

    // Hitung total semua item
    public function getTotalItemsAttribute()
    {
        return $this->items()->count();
    }

    /**
     * Update status pekerjaan based on item statuses
     */
    public function updateStatusPekerjaan()
    {
        if ($this->items->count() === 0) {
            return; // Single-item transaction, skip
        }

        $allItems = $this->items;
        $totalItems = $allItems->count();

        $doneCount = $allItems->where('status_item', 'done')->count();
        $readyCount = $allItems->where('status_item', 'ready')->count();

        if ($doneCount === $totalItems) {
            // Semua item done → transaksi done
            $this->status_pekerjaan = 'done';
            if (! $this->tanggal_selesai) {
                $this->tanggal_selesai = now();
            }
        } elseif ($readyCount + $doneCount === $totalItems) {
            // Semua item ready/done → transaksi ready
            $this->status_pekerjaan = 'ready';
        } else {
            // Masih ada yang proses → transaksi tetap proses
            $this->status_pekerjaan = 'proses';
        }

        $this->save();
    }

    // ========== SCOPES ==========

    public function scopeToday($query)
    {
        return $query->whereDate('tanggal_transaksi', now());
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status_pekerjaan', $status);
    }

    public function scopeWithItems($query)
    {
        return $query->with('items');
    }
}
