<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fixture extends Model
{
    protected $fillable = [
        'league_id', 'home_team_id', 'away_team_id', 'kickoff_at',
        'home_score', 'away_score', 'status', 'minute', 'day',
    ];

    protected $casts = ['kickoff_at' => 'datetime'];

    public function league()   { return $this->belongsTo(League::class); }
    public function homeTeam() { return $this->belongsTo(Team::class, 'home_team_id'); }
    public function awayTeam() { return $this->belongsTo(Team::class, 'away_team_id'); }

    // status: upcoming | live | finished ; day: yesterday | today | tomorrow
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'live'     => '● مباشر ' . ($this->minute ? $this->minute . "'" : ''),
            'finished' => 'انتهت',
            default    => optional($this->kickoff_at)->format('H:i') ?? 'قريبًا',
        };
    }

    public function getStatusCssAttribute(): string
    {
        return match ($this->status) {
            'live' => 'live', 'finished' => 'fin', default => 'up',
        };
    }
}
