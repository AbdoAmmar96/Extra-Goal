<?php

namespace App\Http\Controllers;

use App\Models\Fixture;

class MatchController extends Controller
{
    public function index()
    {
        $days = [
            'yesterday' => Fixture::with(['homeTeam', 'awayTeam', 'league'])->where('day', 'yesterday')->get(),
            'today'     => Fixture::with(['homeTeam', 'awayTeam', 'league'])->where('day', 'today')->get(),
            'tomorrow'  => Fixture::with(['homeTeam', 'awayTeam', 'league'])->where('day', 'tomorrow')->get(),
        ];
        return view('site.matches', compact('days'));
    }
}
