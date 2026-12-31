<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CountryEconomicData extends Model
{
    use HasFactory;

    protected $table = 'country_economic_data';

    protected $fillable = [
        'country_id',
        'indicator_type',
        'indicator_value',
        'indicator_year',
        'source',
        'raw_payload',
        'last_synced_at',
    ];

    protected $casts = [
        'indicator_value' => 'decimal:2',
        'indicator_year'  => 'integer',
        'raw_payload'     => 'array',
        'last_synced_at'  => 'datetime',
    ];

    public function getGdpPerCapitaAttribute()
    {
        return $this->indicator_value;
    }

    public function getYearAttribute()
    {
        return $this->indicator_year;
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
