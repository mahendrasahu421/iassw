<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'membership_application_id',
        'membership_payment_id',
        'user_id',
        'billing_name',
        'billing_email',
        'billing_organization',
        'billing_address',
        'billing_country',
        'tax_id',
        'subtotal',
        'registration_fee',
        'total',
        'currency',
        'status',
        'pdf_path',
        'invoice_date',
        'due_date',
    ];

    protected $casts = [
        'subtotal'         => 'decimal:2',
        'registration_fee' => 'decimal:2',
        'total'            => 'decimal:2',
        'invoice_date'     => 'date',
        'due_date'         => 'date',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(MembershipApplication::class, 'membership_application_id');
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(MembershipPayment::class, 'membership_payment_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function generateNumber(): string
    {
        $year = date('Y');
        $last = self::whereYear('created_at', $year)->orderBy('id', 'desc')->first();
        $seq = $last ? ($last->id + 1) : 1;
        return sprintf('INV-%s-%05d', $year, $seq);
    }
}
