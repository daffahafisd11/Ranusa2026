<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Business extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';
    public const STATUS_UNDER_REVIEW = 'under_review';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_REVISION_REQUIRED = 'revision_required';
    public const STATUS_DELETION_REQUESTED = 'deletion_requested';

    public const TYPE_UMKM = 'umkm';
    public const TYPE_CULINARY = 'culinary';
    public const TYPE_TOURISM = 'tourism';
    public const TYPE_CREATIVE = 'creative';

    public const FREE_MAX_PHOTOS = 5;
    public const FREE_MAX_PRODUCTS = 10;

    protected $fillable = [
        'user_id',
        'category_id',
        'region_id',
        'name',
        'slug',
        'business_type',
        'is_hidden_gem',
        'short_description',
        'description',
        'local_story',
        'address',
        'latitude',
        'longitude',
        'whatsapp',
        'phone',
        'email',
        'website',
        'instagram',
        'price_range',
        'cover_image',
        'status',
        'rejection_reason',
        'is_featured',
        'is_active',
        'rating_avg',
        'reviews_count',
        'views_count',
        'verified_at',
        'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'is_hidden_gem' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
            'rating_avg' => 'float',
            'reviews_count' => 'integer',
            'views_count' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(BusinessPhoto::class)->orderBy('sort_order')->orderBy('id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(BusinessProduct::class)->orderBy('sort_order')->orderBy('id');
    }

    public function operatingHours(): HasMany
    {
        return $this->hasMany(BusinessOperatingHour::class)->orderBy('day_of_week');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function publishedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('status', Review::STATUS_PUBLISHED);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function bookmarkedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'bookmarks')->withTimestamps();
    }

    public function reports(): MorphMany
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(Promotion::class);
    }

    public function activePromotion(): HasOne
    {
        return $this->hasOne(Promotion::class)
            ->where('status', Promotion::STATUS_ACTIVE)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>', now())
            ->latest('ends_at');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(BusinessView::class);
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(BusinessClick::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED)->where('is_active', true);
    }

    public function scopeHiddenGems(Builder $query): Builder
    {
        return $query->where('is_hidden_gem', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('is_featured', true)
                ->orWhereHas('activePromotion', fn (Builder $p) => $p->where('is_featured', true));
        });
    }

    public function hasActivePromotion(): bool
    {
        if ($this->relationLoaded('activePromotion')) {
            return $this->activePromotion !== null;
        }

        return $this->activePromotion()->exists();
    }

    public function maxPhotosLimit(): int
    {
        $promo = $this->relationLoaded('activePromotion') ? $this->activePromotion : $this->activePromotion()->with('package')->first();

        if ($promo && $promo->package) {
            return max(self::FREE_MAX_PHOTOS, (int) $promo->package->max_photos);
        }

        return self::FREE_MAX_PHOTOS;
    }

    public function maxProductsLimit(): int
    {
        $promo = $this->relationLoaded('activePromotion') ? $this->activePromotion : $this->activePromotion()->with('package')->first();

        if ($promo && $promo->package) {
            return max(self::FREE_MAX_PRODUCTS, (int) $promo->package->max_products);
        }

        return self::FREE_MAX_PRODUCTS;
    }

    public function recalculateRating(): void
    {
        $stats = $this->reviews()
            ->where('status', Review::STATUS_PUBLISHED)
            ->selectRaw('COUNT(*) as total, COALESCE(AVG(rating), 0) as average')
            ->first();

        $this->update([
            'reviews_count' => (int) ($stats->total ?? 0),
            'rating_avg' => round((float) ($stats->average ?? 0), 2),
        ]);
    }

    public function coverImageUrl(): string
    {
        $path = $this->cover_image;
        if (! $path && $this->relationLoaded('photos') && $this->photos->isNotEmpty()) {
            $path = ($this->photos->firstWhere('is_primary', true) ?? $this->photos->first())->path;
        }

        if (! $path) {
            return asset('images/placeholder-heritage.svg');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with(ltrim($path, '/'), 'images/')) {
            return asset(ltrim($path, '/'));
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    public function whatsappUrl(?string $message = null): ?string
    {
        if (! $this->whatsapp) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->whatsapp);
        if (! $digits) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        $text = $message ?? "Halo {$this->name}, saya menemukan usaha Anda melalui platform RANUSA dan ingin bertanya lebih lanjut.";

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($text);
    }

    public function businessTypeLabel(): string
    {
        return match ($this->business_type) {
            self::TYPE_CULINARY => 'Kuliner Tradisional',
            self::TYPE_TOURISM => 'Destinasi Wisata',
            self::TYPE_CREATIVE => 'Ekonomi Kreatif',
            default => 'UMKM Lokal',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'Disetujui',
            self::STATUS_UNDER_REVIEW => 'Dalam Peninjauan',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_REVISION_REQUIRED => 'Perlu Revisi',
            self::STATUS_DELETION_REQUESTED => 'Pengajuan Hapus',
            default => 'Menunggu Verifikasi',
        };
    }
}
