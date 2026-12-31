<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipFieldOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'form_field_id',
        'option_label',
        'option_value',
        'sort_order',
        'is_default',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_default' => 'boolean',
    ];

    public function field(): BelongsTo
    {
        return $this->belongsTo(MembershipFormField::class, 'form_field_id');
    }
}
