<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pharmacy extends Model
{
    protected $fillable = ['user_id', 'name', 'city', 'area', 'address', 'phone', 'delivery_fee', 'is_open', 'rating'];

    protected $casts = ['is_open' => 'boolean', 'rating' => 'decimal:1'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(PharmacyStock::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
