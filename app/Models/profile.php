<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $table = 'profile';

    protected $fillable = [
        'nama_usaha',
        'alamat',
        'nomor_kontak',
        'email',
        'logo_url',
        'jam_operasional',
        'google_maps_url',
        'telegram_bot_username',
        'telegram_bot_token',
        'telegram_chat_id',
        'telegram_status',
        'whatsapp_api_token',
        'whatsapp_status',
    ];

    protected $casts = [
        'telegram_status' => 'string',
    ];

    /**
     * Get all media (logo, branding) associated with this profile
     */
    public function media()
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    /**
     * Get brand logo specifically
     */
    public function logo()
    {
        return $this->media()->collection('brand_logo')->first();
    }
}
