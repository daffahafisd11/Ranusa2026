<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaction extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_WAITING_VERIFICATION = 'waiting_verification';
    public const STATUS_PAID = 'paid';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_FAILED = 'failed';
    public const STATUS_CANCELLED = 'cancelled';

    public const GATEWAY_MIDTRANS_QRIS = 'midtrans_qris';
    public const GATEWAY_QRIS_MANUAL = 'qris_manual';
    public const GATEWAY_SIMULATION = 'simulation';

    protected $fillable = [
        'order_id',
        'user_id',
        'business_id',
        'promotion_package_id',
        'amount',
        'payment_gateway',
        'is_simulation',
        'payment_method',
        'status',
        'snap_token',
        'snap_redirect_url',
        'qris_url',
        'payment_proof',
        'paid_at',
        'verified_by',
        'verified_at',
        'expired_at',
        'payload_snapshot',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'is_simulation' => 'boolean',
            'paid_at' => 'datetime',
            'verified_at' => 'datetime',
            'expired_at' => 'datetime',
            'payload_snapshot' => 'array',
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

    public function package(): BelongsTo
    {
        return $this->belongsTo(PromotionPackage::class, 'promotion_package_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function promotion(): HasOne
    {
        return $this->hasOne(Promotion::class);
    }

    public function paymentNotifications(): HasMany
    {
        return $this->hasMany(PaymentNotification::class)->latest();
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isWaitingVerification(): bool
    {
        return $this->status === self::STATUS_WAITING_VERIFICATION;
    }

    public function formattedAmount(): string
    {
        return 'Rp' . number_format($this->amount, 0, ',', '.');
    }

    public function gatewayLabel(): string
    {
        return match ($this->payment_gateway) {
            self::GATEWAY_QRIS_MANUAL => 'QRIS DBI TECH (Verifikasi Admin)',
            self::GATEWAY_SIMULATION => 'Simulasi QRIS',
            default => 'Midtrans Snap QRIS',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PAID => 'Lunas',
            self::STATUS_WAITING_VERIFICATION => 'Menunggu Verifikasi Admin',
            self::STATUS_EXPIRED => 'Kedaluwarsa',
            self::STATUS_FAILED => 'Gagal',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default => 'Menunggu Pembayaran',
        };
    }
}
