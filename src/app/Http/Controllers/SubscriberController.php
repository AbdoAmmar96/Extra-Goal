<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email']]);
        Subscriber::firstOrCreate(['email' => $data['email']]);
        return response()->json(['ok' => true]);
    }
}
