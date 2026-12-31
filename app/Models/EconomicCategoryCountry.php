<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EconomicCategoryCountry extends Model
{
    use HasFactory;

    protected $table = 'economic_category_countries';

    protected $fillable = [
        'economic_category_id',
        'country_id',
        'is_override',
        'override_reason',
    ];

    protected $casts = [
        'is_override' => 'boolean',
    ];

    public function economicCategory(): BelongsTo
    {
        return $this->belongsTo(EconomicCategory::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
