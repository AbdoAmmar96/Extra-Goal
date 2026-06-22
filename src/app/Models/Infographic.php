<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Infographic extends Model
{
    protected $fillable = ['title', 'image', 'published_at'];
    protected $casts = ['published_at' => 'datetime'];

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) return null;
        return Str::startsWith($this->image, ['http://', 'https://'])
            ? $this->image : Storage::disk('public')->url($this->image);
    }
}
