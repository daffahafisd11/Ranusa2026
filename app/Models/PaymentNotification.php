<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentNotification extends Model
{
    protected $fillable = [
        'transaction_id',
        'order_id',
        'transaction_status',
        'fraud_status',
        'payment_type',
        'gross_amount',
        'signature_key',
        'is_signature_valid',
        'is_processed',
        'raw_payload',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_signature_valid' => 'boolean',
            'is_processed' => 'boolean',
            'raw_payload' => 'array',
            'processed_at' => 'datetime',
        ];
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }
}
