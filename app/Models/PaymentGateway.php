<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentGateway extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'display_name',
        'description',
        'supported_currencies',
        'supported_countries',
        'config',
        'is_active',
        'is_test_mode',
        'sort_order',
    ];

    protected $casts = [
        'supported_currencies' => 'array',
        'supported_countries'  => 'array',
        'config'               => 'array',
        'is_active'            => 'boolean',
        'is_test_mode'         => 'boolean',
        'sort_order'           => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(MembershipPayment::class);
    }
}
