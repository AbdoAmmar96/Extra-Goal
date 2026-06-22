<?php

namespace App\Http\Controllers;

use App\Models\PollOption;

class PollController extends Controller
{
    public function vote(PollOption $option)
    {
        $option->increment('votes');
        $poll = $option->poll->load('options');

        return response()->json([
            'options' => $poll->options->map(fn ($o) => [
                'id' => $o->id, 'votes' => $o->votes, 'percent' => $o->percent(),
            ]),
        ]);
    }
}
