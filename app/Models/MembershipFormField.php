<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MembershipFormField extends Model
{
    use HasFactory;

    protected $fillable = [
        'form_version_id',
        'field_key',
        'label',
        'field_type',
        'placeholder',
        'help_text',
        'default_value',
        'is_required',
        'min_length',
        'max_length',
        'min_value',
        'max_value',
        'validation_rules',
        'field_width',
        'sort_order',
        'css_class',
        'custom_error_message',
        'conditional_rules',
    ];

    protected $casts = [
        'is_required'       => 'boolean',
        'min_length'        => 'integer',
        'max_length'        => 'integer',
        'min_value'         => 'decimal:2',
        'max_value'         => 'decimal:2',
        'sort_order'        => 'integer',
        'conditional_rules' => 'array',
    ];

    public function version(): BelongsTo
    {
        return $this->belongsTo(MembershipFormVersion::class, 'form_version_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(MembershipFieldOption::class, 'form_field_id')->orderBy('sort_order', 'asc');
    }
}
