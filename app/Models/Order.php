<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUSES = [
        'new' => 'جديد - بانتظار مراجعة الصيدلي',
        'review' => 'قيد المراجعة',
        'preparing' => 'قيد التجهيز',
        'ready' => 'جاهز للصرف',
        'delivered' => 'تم التسليم',
        'rejected' => 'مرفوض',
        'cancelled' => 'ملغي',
    ];

    protected $fillable = [
        'code', 'patient_id', 'pharmacy_id', 'fulfillment', 'payment_method', 'status',
        'subtotal', 'delivery_fee', 'total', 'recipient_name', 'recipient_phone',
        'recipient_address', 'notes',
    ];

    protected $casts = ['subtotal' => 'decimal:2', 'delivery_fee' => 'decimal:2', 'total' => 'decimal:2'];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            $order->code ??= static::nextCode();
        });
    }

    public static function nextCode(): string
    {
        do {
            $code = 'ORD-' . strtoupper(Str::random(4));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function pharmacy(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function history(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    public function setStatus(string $status, ?string $note = null, ?int $userId = null): void
    {
        $this->status = $status;
        $this->save();

        $this->history()->create([
            'status' => $status,
            'note' => $note,
            'created_by' => $userId,
        ]);
    }
}
