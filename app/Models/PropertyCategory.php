<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PropertyCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'name',
        'name_so',
        'name_ar',
        'slug',
        'icon',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(PropertyCategory::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(PropertyCategory::class, 'parent_id');
    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class, 'category_id');
    }
}
