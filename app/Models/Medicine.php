<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    protected $fillable = ['name_ar', 'name_en', 'barcode', 'category', 'form', 'strength', 'price', 'requires_prescription', 'warning', 'description'];

    protected $casts = ['requires_prescription' => 'boolean', 'price' => 'decimal:2'];

    public function stocks(): HasMany
    {
        return $this->hasMany(PharmacyStock::class);
    }

    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        if (! $term) {
            return $q;
        }

        return $q->where(function (Builder $w) use ($term) {
            $w->where('name_ar', 'like', "%{$term}%")
                ->orWhere('name_en', 'like', "%{$term}%")
                ->orWhere('category', 'like', "%{$term}%")
                ->orWhere('barcode', 'like', "%{$term}%");
        });
    }

    public function displayName(): string
    {
        return $this->name_en ? "{$this->name_ar} ({$this->name_en})" : $this->name_ar;
    }
}
