<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PharmacyStock extends Model
{
    public const LOW_STOCK_THRESHOLD = 10;

    protected $fillable = ['pharmacy_id', 'medicine_id', 'price', 'quantity', 'is_available'];

    protected $casts = ['price' => 'decimal:2', 'is_available' => 'boolean'];

    public function pharmacy(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    public function statusKey(): string
    {
        if (! $this->is_available || $this->quantity <= 0) {
            return 'out';
        }

        return $this->quantity <= self::LOW_STOCK_THRESHOLD ? 'low' : 'available';
    }
}
