<?php

namespace App\Http\Controllers;

use App\Models\League;

class TournamentController extends Controller
{
    public function index()
    {
        $leagues = League::with(['standings.team', 'scorers'])->orderBy('order')->get();
        return view('site.tournaments', compact('leagues'));
    }
}
