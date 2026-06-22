<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Video extends Model
{
    protected $fillable = ['title', 'category', 'thumbnail', 'url', 'duration', 'views', 'published_at'];
    protected $casts = ['published_at' => 'datetime'];

    // category: goals | docs | interviews
    public function getThumbnailUrlAttribute(): ?string
    {
        if (! $this->thumbnail) return null;
        return Str::startsWith($this->thumbnail, ['http://', 'https://'])
            ? $this->thumbnail : Storage::disk('public')->url($this->thumbnail);
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'goals' => 'أهداف', 'docs' => 'وثائقي', 'interviews' => 'لقاء', default => 'فيديو',
        };
    }
}
