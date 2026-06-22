<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Article extends Model
{
    protected $fillable = [
        'category_id', 'title', 'slug', 'excerpt', 'body', 'image',
        'views', 'is_breaking', 'is_featured', 'status', 'published_at',
    ];

    protected $casts = [
        'is_breaking'  => 'boolean',
        'is_featured'  => 'boolean',
        'published_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }
        return Str::startsWith($this->image, ['http://', 'https://'])
            ? $this->image
            : Storage::disk('public')->url($this->image);
    }

    public function getTimeAgoAttribute(): string
    {
        return optional($this->published_at)->diffForHumans() ?? '';
    }

    public function scopePublished($q)
    {
        return $q->where('status', 'published')->whereNotNull('published_at');
    }

    public function scopeBreaking($q)
    {
        return $q->where('is_breaking', true);
    }

    public function scopeFeatured($q)
    {
        return $q->where('is_featured', true);
    }
}
