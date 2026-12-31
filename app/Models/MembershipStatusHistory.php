<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipStatusHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'membership_application_id',
        'membership_id',
        'from_status',
        'to_status',
        'comment',
        'changed_by',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(MembershipApplication::class, 'membership_application_id');
    }

    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function user(): BelongsTo
    {
        return $this->author();
    }

    public function getRemarksAttribute(): ?string
    {
        return $this->attributes['comment'] ?? null;
    }

    public function setRemarksAttribute(?string $value): void
    {
        $this->attributes['comment'] = $value;
    }
}
