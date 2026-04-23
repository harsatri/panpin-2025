<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'avatar',
        'password',
        'peran',
        'status_akun',
        'last_login',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login' => 'datetime',
        'password' => 'hashed',
    ];

    // ========== RELATIONSHIPS ==========

    /**
     * User has many transactions (as cashier/kasir)
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'id_kasir');
    }

    // Alias for backward compatibility (if needed)
    public function transaksi(): HasMany
    {
        return $this->transactions();
    }

    /**
     * User has many media uploads (audit trail)
     */
    public function mediaUploads(): HasMany
    {
        return $this->hasMany(Media::class, 'uploaded_by');
    }

    public function isPemilik()
    {
        return $this->peran === 'pemilik';
    }

    public function isKasir()
    {
        return $this->peran === 'kasir';
    }

    public function isTeknisi()
    {
        return $this->peran === 'teknisi';
    }

    public function canAccessDashboard()
    {
        return in_array($this->peran, ['pemilik', 'kasir']);
    }

    public function canManageServices()
    {
        return in_array($this->peran, ['pemilik', 'kasir']);
    }

    public function canViewTransactions()
    {
        return in_array($this->peran, ['pemilik', 'kasir', 'teknisi']);
    }

    public function canCreateTransactions()
    {
        return in_array($this->peran, ['pemilik', 'kasir']);
    }

    /**
     * Route for Telegram notifications. Returns user's telegram_chat_id if set,
     * otherwise falls back to configured TELEGRAM_CHAT_ID.
     */
    public function routeNotificationForTelegram($notification = null)
    {
        return $this->telegram_chat_id ?? config('services.telegram.chat_id');
    }

    public function canManageUsers()
    {
        return $this->peran === 'pemilik';
    }

    public function getRoleDisplayName()
    {
        return match ($this->peran) {
            'pemilik' => 'Pemilik',
            'kasir' => 'Kasir',
            'teknisi' => 'Teknisi',
            default => 'Unknown'
        };
    }

    public function getRoleBadgeClass()
    {
        return match ($this->peran) {
            'pemilik' => 'badge-purple',
            'kasir' => 'badge-blue',
            'teknisi' => 'badge-green',
            default => 'badge-gray'
        };
    }
}
