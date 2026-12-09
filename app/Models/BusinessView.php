<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessView extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'business_id',
        'user_id',
        'ip_address',
        'user_agent',
        'referer',
        'viewed_date',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'viewed_date' => 'date',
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
