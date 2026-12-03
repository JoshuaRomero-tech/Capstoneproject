<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'posted_by',
        'title',
        'content',
        'priority',
        'is_active',
        'publish_date',
        'expiry_date',
    ];

    protected $casts = [
        'publish_date' => 'date',
        'expiry_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function postedBy()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    /**
     * Scope: only active, published, and non-expired announcements
     */
    public function scopePublished($query)
    {
        $today = now()->toDateString();

        return $query->where('is_active', true)
            ->whereDate('publish_date', '<=', $today)
            ->where(function ($q) use ($today) {
                $q->whereNull('expiry_date')
                  ->orWhereDate('expiry_date', '>=', $today);
            });
    }
}
