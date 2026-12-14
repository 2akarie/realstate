<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'employee_code',
        'position',
        'phone',
        'hire_date',
        'salary',
        'currency',
        'notes',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'salary'    => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFullNameAttribute(): string
    {
        return $this->user?->name ?? $this->employee_code;
    }

    public function assignedProperties(): HasMany
    {
        return $this->hasMany(Property::class, 'agent_id');
    }

    public function rentalContracts(): HasMany
    {
        return $this->hasMany(RentalContract::class, 'agent_id');
    }

    public function saleContracts(): HasMany
    {
        return $this->hasMany(SaleContract::class, 'agent_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'agent_id');
    }
}
