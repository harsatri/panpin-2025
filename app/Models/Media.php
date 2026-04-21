<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Media extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model
     */
    protected $table = 'media';

    /**
     * The attributes that are mass assignable
     */
    protected $fillable = [
        'mediable_id',
        'mediable_type',
        'collection',
        'filename',
        'original_name',
        'mime_type',
        'size',
        'disk',
        'path',
        'visibility',
        'checksum',
        'uploaded_by',
        'uploaded_at',
    ];

    /**
     * The attributes that should be cast
     */
    protected $casts = [
        'uploaded_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'size' => 'integer',
    ];

    /**
     * The accessors to append to model's array form
     */
    protected $appends = [
        'formatted_size',
        'is_image',
        'is_pdf',
        'thumbnail_url',
        'download_url',
    ];

    // ===== RELATIONSHIPS =====

    /**
     * Get the parent mediable model (Service, Transaction, or Profile)
     */
    public function mediable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the user who uploaded this media
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // ===== ACCESSORS =====

    /**
     * Format file size for display (e.g., "2.5 MB")
     */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->size;
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, 2).' '.$units[$pow];
    }

    /**
     * Check if media is an image
     */
    public function getIsImageAttribute(): bool
    {
        return Str::startsWith($this->mime_type, 'image/');
    }

    /**
     * Check if media is a PDF
     */
    public function getIsPdfAttribute(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    /**
     * Get thumbnail URL for images (for views)
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        if (! $this->is_image) {
            return null;
        }

        // Return storage URL
        if ($this->visibility === 'public' && $this->disk === 'public') {
            return asset('storage/'.$this->path);
        }

        // For private, would need signed route
        return null;
    }

    /**
     * Get download URL (protected route)
     */
    public function getDownloadUrlAttribute(): string
    {
        return route('media.download', ['media' => $this->id]);
    }

    // ===== MUTATORS =====

    /**
     * Set filename to UUID if not provided
     */
    public function setFilenameAttribute($value): void
    {
        $this->attributes['filename'] = $value ?? Str::uuid().'.'.pathinfo($this->original_name, PATHINFO_EXTENSION);
    }

    /**
     * Automatically calculate checksum on create
     */
    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->filename)) {
                $ext = pathinfo($model->original_name, PATHINFO_EXTENSION);
                $model->filename = Str::uuid().'.'.$ext;
            }
        });
    }

    // ===== SCOPES =====

    /**
     * Filter by collection
     */
    public function scopeCollection($query, $collection)
    {
        return $query->where('collection', $collection);
    }

    /**
     * Filter by visibility
     */
    public function scopePublic($query)
    {
        return $query->where('visibility', 'public');
    }

    /**
     * Filter by disk
     */
    public function scopeOnDisk($query, $disk)
    {
        return $query->where('disk', $disk);
    }

    // ===== CONSTANTS =====

    /**
     * Supported media collections
     */
    public const COLLECTIONS = [
        'service_gallery' => ['image/jpeg', 'image/png', 'image/webp'],
        'transaction_progress' => ['image/jpeg', 'image/png'],
        'invoice_pdf' => ['application/pdf'],
        'finance_export' => ['application/pdf', 'text/csv', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        'brand_logo' => ['image/jpeg', 'image/png', 'image/svg+xml'],
    ];

    /**
     * Max file sizes per collection (in bytes)
     */
    public const MAX_SIZES = [
        'service_gallery' => 5 * 1024 * 1024,  // 5 MB
        'transaction_progress' => 3 * 1024 * 1024,  // 3 MB
        'invoice_pdf' => 10 * 1024 * 1024,  // 10 MB
        'finance_export' => 20 * 1024 * 1024,  // 20 MB
        'brand_logo' => 2 * 1024 * 1024,  // 2 MB
    ];
}
