<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WpPostMeta extends Model
{
    protected $table = 'iassw_postmeta';
    protected $primaryKey = 'meta_id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'meta_id',
        'post_id',
        'meta_key',
        'meta_value',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(WpPost::class, 'post_id', 'ID');
    }
}
