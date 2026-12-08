<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Doctor extends Model
{
    protected $fillable = ['user_id', 'specialty', 'clinic_name', 'bio', 'consultation_fee'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
