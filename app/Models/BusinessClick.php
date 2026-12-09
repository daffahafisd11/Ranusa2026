<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessClick extends Model
{
    public $timestamps = false;

    public const TYPE_WHATSAPP = 'whatsapp';
    public const TYPE_LOCATION = 'location';
    public const TYPE_WEBSITE = 'website';
    public const TYPE_INSTAGRAM = 'instagram';

    protected $fillable = [
        'business_id',
        'user_id',
        'click_type',
        'ip_address',
        'clicked_date',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'clicked_date' => 'date',
            'created_at' => 'datetime',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
