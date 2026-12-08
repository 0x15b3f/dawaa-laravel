<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Prescription extends Model
{
    public const STATUSES = [
        'sent' => 'مرسلة للصيدلية',
        'review' => 'قيد المراجعة',
        'ready' => 'جاهز للصرف',
        'dispensed' => 'تم الصرف',
        'rejected' => 'مرفوض',
    ];

    protected $fillable = ['code', 'doctor_id', 'patient_id', 'diagnosis', 'notes', 'status'];

    protected static function booted(): void
    {
        static::creating(function (Prescription $rx) {
            $rx->code ??= static::nextCode();
        });
    }

    public static function nextCode(): string
    {
        do {
            $code = 'RX-' . strtoupper(Str::random(4));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class);
    }
}
