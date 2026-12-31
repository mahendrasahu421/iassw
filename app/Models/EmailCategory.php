<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class EmailCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'badge_color',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        $clear = function () {
            try {
                Cache::forget('iassw_email_templates_all_v1');
            } catch (\Throwable $e) {
                // ignore
            }
        };
        static::saved($clear);
        static::deleted($clear);
    }

    public function emailTemplates(): HasMany
    {
        return $this->hasMany(EmailTemplate::class, 'email_category_id');
    }
}
