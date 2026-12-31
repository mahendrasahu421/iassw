<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipReminderLog extends Model
{
    protected $fillable = [
        'arm_member_id',
        'user_id',
        'email',
        'reminder_type',
        'expiry_date_snapshot',
        'sent_at',
    ];

    protected $casts = [
        'expiry_date_snapshot' => 'date',
        'sent_at'              => 'datetime',
    ];
}
