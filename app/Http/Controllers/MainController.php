<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\Team;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function home()
    {
        $teams = Team::all();
        return view('home', compact('teams'));
    }

    public function match()
    {
        $competitions = Competition::with(['homeTeam', 'awayTeam'])->orderBy('date_match')->get();

        return view('match', compact('competitions'));
    }
    public function ligue()
    {
        $teams = Team::all();
        return view('ligue', compact('teams'));
    }

    public function login()
    {
        return view('auth.login');
    }

    public function admin()
    {
        return view('admin');
    }
}
