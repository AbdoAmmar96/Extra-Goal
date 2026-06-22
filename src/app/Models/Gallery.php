<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    protected $fillable = ['title', 'cover', 'images', 'published_at'];
    protected $casts = ['images' => 'array', 'published_at' => 'datetime'];

    public function getCoverUrlAttribute(): ?string
    {
        if (! $this->cover) return null;
        return Str::startsWith($this->cover, ['http://', 'https://'])
            ? $this->cover : Storage::disk('public')->url($this->cover);
    }

    public function getPhotosCountAttribute(): int
    {
        return is_array($this->images) ? count($this->images) : 0;
    }
}
