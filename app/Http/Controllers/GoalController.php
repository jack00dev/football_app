<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\Goal;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;

class GoalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $goals = Goal::with(['competition', 'team', 'player', 'assistPlayer'])->get();
        return view('goals.index', compact('goals'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $competitions = Competition::all();
        $teams = Team::all();
        $players = Player::all();
        return view('goals.create', compact('competitions', 'teams', 'players'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'competition_id' => 'required|exists:competitions,id',
            'team_id' => 'required|exists:teams,id',
            'player_id' => 'required|exists:players,id',
            'minute' => 'required|integer|min:0|max:120',
            'half' => 'required|in:1,2',
            'type' => 'required|in:normal,penalty,own_goal,free_kick,header',
        ]);

        Goal::create($request->all());
        return redirect()->route('goals.index')->with('success', 'But enregistré avec succès.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Goal $goal)
    {
        return view('goals.show', compact('goal'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Goal $goal)
    {
        $competitions = Competition::all();
        $teams = Team::all();
        $players = Player::all();
        return view('goals.edit', compact('goal', 'competitions', 'teams', 'players'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Goal $goal)
    {
        $request->validate([
            'minute' => 'required|integer|min:0|max:120',
            'type' => 'required|in:normal,penalty,own_goal,free_kick,header',
        ]);

        $goal->update($request->all());
        return redirect()->route('goals.index')->with('success', 'But mis à jour.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Goal $goal)
    {
        $goal->delete();
        return redirect()->route('goals.index')->with('success', 'But supprimé.');
    }
}
