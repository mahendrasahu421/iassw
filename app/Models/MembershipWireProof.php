<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipWireProof extends Model
{
    protected $fillable = [
        'user_id',
        'arm_member_id',
        'membership_application_id',
        'membership_plan_id',
        'member_name',
        'member_email',
        'amount',
        'currency',
        'bank_name',
        'transaction_reference',
        'transfer_date',
        'proof_file_path',
        'notes',
        'status',
        'reviewed_by',
        'reviewed_at',
        'admin_remarks',
    ];

    protected $casts = [
        'amount'        => 'decimal:2',
        'transfer_date' => 'date',
        'reviewed_at'   => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function armMember(): BelongsTo
    {
        return $this->belongsTo(ArmMember::class, 'arm_member_id', 'arm_member_id');
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function getProofUrlAttribute(): string
    {
        return route('wire-proofs.view', $this->id);
    }
}
