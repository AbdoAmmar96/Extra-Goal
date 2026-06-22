<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Standing extends Model
{
    protected $fillable = [
        'league_id', 'team_id', 'played', 'won', 'drawn', 'lost',
        'goals_for', 'goals_against', 'points', 'form',
    ];

    public function league() { return $this->belongsTo(League::class); }
    public function team()   { return $this->belongsTo(Team::class); }

    public function getGoalDiffAttribute(): int
    {
        return (int) $this->goals_for - (int) $this->goals_against;
    }
}
