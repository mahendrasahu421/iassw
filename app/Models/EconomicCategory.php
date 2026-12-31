<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class EconomicCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'min_gdp',
        'max_gdp',
        'indicator',
        'price_multiplier',
        'badge_color',
        'badge_bg',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'min_gdp'          => 'decimal:2',
        'max_gdp'          => 'decimal:2',
        'price_multiplier' => 'decimal:2',
        'is_active'        => 'boolean',
        'sort_order'       => 'integer',
    ];

    public function getPricingMultiplierAttribute()
    {
        return $this->attributes['price_multiplier'] ?? 1.00;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }

    public function categoryCountries(): HasMany
    {
        return $this->hasMany(EconomicCategoryCountry::class);
    }

    public function countries(): BelongsToMany
    {
        return $this->belongsToMany(Country::class, 'economic_category_countries')
            ->withPivot('is_override', 'override_reason')
            ->withTimestamps();
    }

    public function categoryPrices(): HasMany
    {
        return $this->hasMany(MembershipCategoryPrice::class);
    }
}
