<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionItem extends Model
{
    protected $fillable = [
        'transaction_id',
        'nama_barang',
        'warna',
        'jenis_layanan',
        'id_layanan',
        'harga_satuan',
        'qty',
        'subtotal',
        'status_item',
        'catatan_item',
        'tanggal_estimasi_selesai',
        'tanggal_selesai',
        'tanggal_diambil',
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'qty' => 'integer',
        'tanggal_estimasi_selesai' => 'date',
        'tanggal_selesai' => 'datetime',
        'tanggal_diambil' => 'datetime',
    ];

    // Relationship ke Transaction (Parent)
    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    // Relationship ke Service
    public function layanan()
    {
        return $this->belongsTo(Service::class, 'id_layanan');
    }

    // Auto calculate subtotal
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($item) {
            $item->subtotal = $item->harga_satuan * $item->qty;
        });

        static::updating(function ($item) {
            $item->subtotal = $item->harga_satuan * $item->qty;
        });
    }
}
