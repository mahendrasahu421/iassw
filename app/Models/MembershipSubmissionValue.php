<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipSubmissionValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'form_submission_id',
        'field_key',
        'field_label',
        'field_type',
        'field_value',
        'file_path',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(MembershipFormSubmission::class, 'form_submission_id');
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(MembershipFormField::class, 'field_key', 'field_key');
    }

    public function getLabelAttribute(): string
    {
        return $this->field_label ?: ($this->field->label ?? ucwords(str_replace('_', ' ', $this->field_key)));
    }
}
