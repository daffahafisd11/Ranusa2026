<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Submission extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';
    public const STATUS_UNDER_REVIEW = 'under_review';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_REVISION_REQUIRED = 'revision_required';

    protected $fillable = [
        'user_id',
        'business_id',
        'category_id',
        'region_id',
        'title',
        'slug',
        'business_type',
        'is_hidden_gem',
        'description',
        'local_story',
        'address',
        'latitude',
        'longitude',
        'contact_whatsapp',
        'cover_image',
        'status',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_hidden_gem' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(SubmissionHistory::class)->orderByDesc('created_at')->orderByDesc('id');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_UNDER_REVIEW => 'Sedang Ditinjau',
            self::STATUS_APPROVED => 'Disetujui',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_REVISION_REQUIRED => 'Perlu Revisi',
            default => 'Menunggu',
        };
    }

    public function coverImageUrl(): string
    {
        if (! $this->cover_image) {
            return asset('images/placeholder-heritage.svg');
        }

        if (str_starts_with($this->cover_image, 'http://') || str_starts_with($this->cover_image, 'https://')) {
            return $this->cover_image;
        }

        if (str_starts_with(ltrim($this->cover_image, '/'), 'images/')) {
            return asset(ltrim($this->cover_image, '/'));
        }

        return asset('storage/' . ltrim($this->cover_image, '/'));
    }
}
