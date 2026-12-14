<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_number',
        'payable_type',
        'payable_id',
        'amount',
        'currency',
        'payment_method',
        'payment_date',
        'period_from',
        'period_to',
        'is_deposit',
        'notes',
        'recorded_by',
    ];

    protected $casts = [
        'amount'         => 'decimal:2',
        'payment_method' => PaymentMethod::class,
        'payment_date'   => 'date',
        'period_from'    => 'date',
        'period_to'      => 'date',
        'is_deposit'     => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($payment) {
            if (empty($payment->receipt_number)) {
                $payment->receipt_number = 'REC-' . date('Ymd') . '-' . strtoupper(Str::random(4));
            }
        });
    }

    public function payable(): MorphTo
    {
        return $this->morphTo();
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
