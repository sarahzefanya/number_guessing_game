<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GameController extends Controller
{
    // Start (rules) page
    public function start()
    {
        return view('game.start');  // resources/views/game/start.blade.php
    }

    // Called when user clicks "Start Game"
    public function begin(Request $request)
    {
        // (re)start a round
        $request->session()->put('secret_number', rand(1, 100));
        return redirect()->route('game.index');
    }

    // Guessing page
    public function index(Request $request)
    {
        // If user navigates directly to /game, ensure a number exists
        if (!$request->session()->has('secret_number')) {
            $request->session()->put('secret_number', rand(1, 100));
        }
        return view('game.welcome'); // resources/views/game/welcome.blade.php
    }

    // Handle guesses
    public function guess(Request $request)
    {
        $number = $request->session()->get('secret_number');
        $guess  = (int) $request->input('guess');

        if ($guess === $number) {
            $message = "🎉 Correct! You guessed the number {$guess}.";
            // new round
            $request->session()->put('secret_number', rand(1, 100));
        } elseif ($guess < $number) {
            $message = "👉 You guessed {$guess}. The number is higher.";
        } else {
            $message = "👉 You guessed {$guess}. The number is lower.";
        }

        return back()->with('message', $message);
    }
}
