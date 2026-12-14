<?php

namespace App\Models;

use App\Enums\ListingType;
use App\Enums\PropertyStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Property extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference_code',
        'title',
        'slug',
        'description',
        'description_so',
        'description_ar',
        'category_id',
        'listing_type',
        'status',
        'area_sqm',
        'bedrooms',
        'bathrooms',
        'floors',
        'year_built',
        'price',
        'currency',
        'price_period',
        'location_id',
        'address',
        'latitude',
        'longitude',
        'owner_id',
        'agent_id',
        'is_featured',
        'is_verified',
        'published_at',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'listing_type' => ListingType::class,
        'status'       => PropertyStatus::class,
        'area_sqm'     => 'decimal:2',
        'price'        => 'decimal:2',
        'latitude'     => 'float',
        'longitude'    => 'float',
        'is_featured'  => 'boolean',
        'is_verified'  => 'boolean',
        'published_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($property) {
            if (empty($property->reference_code)) {
                $property->reference_code = 'RE-' . strtoupper(Str::random(6));
            }
            if (empty($property->slug)) {
                $property->slug = Str::slug($property->title) . '-' . strtolower(Str::random(4));
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PropertyCategory::class, 'category_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(PropertyOwner::class, 'owner_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'agent_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order');
    }

    public function coverImage()
    {
        return $this->hasOne(PropertyImage::class)->where('is_cover', true);
    }

    public function videos(): HasMany
    {
        return $this->hasMany(PropertyVideo::class);
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(PropertyFeature::class, 'property_feature_values', 'property_id', 'feature_id')
                    ->withPivot('value')
                    ->withTimestamps();
    }

    public function rentalContracts(): HasMany
    {
        return $this->hasMany(RentalContract::class);
    }

    public function saleContracts(): HasMany
    {
        return $this->hasMany(SaleContract::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('status', PropertyStatus::Available);
    }

    public function scopeForRent($query)
    {
        return $query->where('listing_type', ListingType::ForRent);
    }

    public function scopeForSale($query)
    {
        return $query->where('listing_type', ListingType::ForSale);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at');
    }

    // Accessors
    public function getFormattedPriceAttribute(): string
    {
        $symbol = $this->currency === 'USD' ? '$' : 'SOS ';
        $formatted = number_format($this->price, 0);

        if ($this->listing_type === ListingType::ForRent && $this->price_period) {
            return "{$symbol}{$formatted} / {$this->price_period}";
        }

        return "{$symbol}{$formatted}";
    }
}
