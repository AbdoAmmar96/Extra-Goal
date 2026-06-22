<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class League extends Model
{
    protected $fillable = ['key', 'name', 'logo', 'order'];

    public function teams()     { return $this->hasMany(Team::class); }
    public function standings() { return $this->hasMany(Standing::class); }
    public function fixtures()  { return $this->hasMany(Fixture::class); }
    public function scorers()   { return $this->hasMany(Scorer::class)->orderByDesc('goals'); }

    public function getLogoUrlAttribute(): ?string
    {
        if (! $this->logo) return null;
        return Str::startsWith($this->logo, ['http://', 'https://'])
            ? $this->logo : Storage::disk('public')->url($this->logo);
    }
}
