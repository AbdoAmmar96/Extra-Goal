<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scorer extends Model
{
    protected $fillable = ['league_id', 'name', 'team', 'goals'];

    public function league() { return $this->belongsTo(League::class); }
}
