<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleInstallment extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_contract_id',
        'installment_number',
        'amount',
        'due_date',
        'is_paid',
        'paid_at',
    ];

    protected $casts = [
        'amount'   => 'decimal:2',
        'due_date' => 'date',
        'is_paid'  => 'boolean',
        'paid_at'  => 'date',
    ];

    public function contract(): BelongsTo
    {
        return $this->belongsTo(SaleContract::class, 'sale_contract_id');
    }
}
