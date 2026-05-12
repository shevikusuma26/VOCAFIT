<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Update extends Model
{
    protected $table = 'updates';

    protected $fillable = [
        'author_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'category',
        'status',
        'is_pinned',
        'published_at',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'berita' => 'Berita',
            'tips' => 'Tips Fitness',
            'pengumuman' => 'Pengumuman',
            'event' => 'Event',
            default => '-',
        };
    }

    public function getCategoryColorAttribute(): string
    {
        return match($this->category) {
            'berita' => 'primary',
            'tips' => 'success',
            'pengumuman' => 'warning',
            'event' => 'accent',
            default => 'secondary',
        };
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($update) {
            if (empty($update->slug)) {
                $update->slug = Str::slug($update->title) . '-' . Str::random(5);
            }
            if (empty($update->published_at) && $update->status === 'published') {
                $update->published_at = now();
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
