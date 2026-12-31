<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SecretariatEnquiry extends Model
{
    protected $fillable = [
        'source',
        'name',
        'email',
        'institution',
        'country_id',
        'message',
        'status',
        'ip_address',
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
}
