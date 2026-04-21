<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'service';

    protected $fillable = [
        'nama_layanan',
        'kategori_layanan',
        'deskripsi',
        'harga',
        'estimasi_waktu',
        'estimasi_hari',
        'status_layanan',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'estimasi_hari' => 'integer',
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaction::class, 'id_layanan');
    }

    /**
     * Get all media (images) associated with this service
     */
    public function media()
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    /**
     * Get service gallery images specifically
     */
    public function images()
    {
        return $this->media()->collection('service_gallery');
    }

    public function scopeAktif($query)
    {
        return $query->where('status_layanan', 'aktif');
    }
}
