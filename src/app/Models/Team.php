<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['league_id', 'name', 'color'];

    public function league()   { return $this->belongsTo(League::class); }
    public function standing() { return $this->hasOne(Standing::class); }

    public function getInitialsAttribute(): string
    {
        return mb_substr($this->name, 0, 2);
    }
}
