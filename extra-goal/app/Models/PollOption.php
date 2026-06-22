<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PollOption extends Model
{
    protected $fillable = ['poll_id', 'label', 'votes'];

    public function poll()
    {
        return $this->belongsTo(Poll::class);
    }

    public function percent(): int
    {
        $total = $this->poll->totalVotes();
        return $total > 0 ? (int) round($this->votes / $total * 100) : 0;
    }
}
