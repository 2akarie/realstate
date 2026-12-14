<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'customer_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'agent_id',
        'employee_id',
        'scheduled_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    // ─── Relationships ───────────────────────────────────────────────────────

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'agent_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    /**
     * Get the display name for the customer (from record or direct field).
     */
    public function getContactNameAttribute(): string
    {
        return $this->customer?->full_name ?? $this->customer_name ?? 'Unknown';
    }

    /**
     * Get the display phone for the customer.
     */
    public function getContactPhoneAttribute(): ?string
    {
        return $this->customer?->phone ?? $this->customer_phone;
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('scheduled_at', '>=', now())->where('status', '!=', 'cancelled');
    }
}
