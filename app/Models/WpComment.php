<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class WpComment extends Model
{
    protected $table = 'iassw_comments';
    protected $primaryKey = 'comment_ID';
    public $timestamps = false;

    protected $fillable = [
        'comment_post_ID',
        'comment_author',
        'comment_author_email',
        'comment_author_url',
        'comment_author_IP',
        'comment_date',
        'comment_date_gmt',
        'comment_content',
        'comment_karma',
        'comment_approved',
        'comment_agent',
        'comment_type',
        'comment_parent',
        'user_id',
    ];

    protected $casts = [
        'comment_date' => 'datetime',
        'comment_date_gmt' => 'datetime',
    ];

    public function post()
    {
        return $this->belongsTo(WpPost::class, 'comment_post_ID', 'ID');
    }

    public function scopeApproved($query)
    {
        return $query->where('comment_approved', '1');
    }

    public function getFormattedDateAttribute(): string
    {
        if ($this->comment_date) {
            return $this->comment_date->format('d/m/y');
        }
        return '';
    }

    public function getInitialsAttribute(): string
    {
        $name = trim($this->comment_author ?? 'User');
        // Clean prefixes like Dr., Prof., Mr., Ms., Mrs.
        $clean = preg_replace('/^(dr\.|prof\.|mr\.|ms\.|mrs\.)\s+/i', '', $name);
        $words = preg_split('/\s+/', trim($clean));
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($clean, 0, 2));
    }
}
