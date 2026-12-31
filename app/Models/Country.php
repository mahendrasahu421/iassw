<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Country extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'iso2',
        'iso3',
        'num_code',
        'phone_code',
        'currency_code',
        'currency_symbol',
        'flag_emoji',
        'flag_url',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active'   => 'boolean',
        'sort_order'  => 'integer',
    ];

    /**
     * Active scope.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('name', 'asc');
    }

    /**
     * Economic Data relationship.
     */
    public function economicData(): HasMany
    {
        return $table = $this->hasMany(CountryEconomicData::class);
    }

    /**
     * Current / latest GDP per capita record.
     */
    public function latestGdpPerCapita(): HasOne
    {
        return $this->hasOne(CountryEconomicData::class)->ofMany(
            ['indicator_year' => 'max', 'id' => 'max'],
            function ($query) {
                $query->where('indicator_type', 'gdp_per_capita');
            }
        );
    }

    public function latestEconomicData(): HasOne
    {
        return $this->latestGdpPerCapita();
    }

    public function getIsOverrideAttribute(): bool
    {
        return (bool) ($this->categoryAssignment->is_override ?? false);
    }

    public function getOverrideNotesAttribute(): ?string
    {
        return $this->categoryAssignment->override_reason ?? null;
    }

    public function getEconomicCategoryIdAttribute(): ?int
    {
        return $this->categoryAssignment->economic_category_id ?? null;
    }

    /**
     * Economic category assignment.
     */
    public function categoryAssignment(): HasOne
    {
        return $this->hasOne(EconomicCategoryCountry::class);
    }

    /**
     * Economic category.
     */
    public function economicCategory()
    {
        return $this->hasOneThrough(
            EconomicCategory::class,
            EconomicCategoryCountry::class,
            'country_id',
            'id',
            'id',
            'economic_category_id'
        );
    }

    /**
     * Direct country pricing overrides.
     */
    public function countryPrices(): HasMany
    {
        return $this->hasMany(MembershipCountryPrice::class);
    }

    /**
     * Applications submitted from this country.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(MembershipApplication::class);
    }

    /**
     * States / Provinces belonging to this country.
     */
    public function states(): HasMany
    {
        return $this->hasMany(State::class)->orderBy('name', 'asc');
    }

    /**
     * Cities belonging to this country.
     */
    public function cities(): HasMany
    {
        return $this->hasMany(City::class)->orderBy('name', 'asc');
    }

    /**
     * Directory members belonging to this country.
     */
    public function members(): HasMany
    {
        return $this->hasMany(ArmMember::class, 'country_id');
    }
}
