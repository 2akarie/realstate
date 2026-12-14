<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PropertyFeature extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_so',
        'name_ar',
        'icon',
        'field_type',
    ];

    public function properties(): BelongsToMany
    {
        return $this->belongsToMany(Property::class, 'property_feature_values', 'feature_id', 'property_id')
                    ->withPivot('value')
                    ->withTimestamps();
    }
}
