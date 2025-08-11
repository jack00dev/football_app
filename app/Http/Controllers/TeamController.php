<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\Goal;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class TeamController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teams = Team::all();
        return view('teams.index', compact('teams'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teams.create', [
            'teams' => Team::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:teams|max:255',
            'image' => 'required|image|max:2048',
        ]);

        $data = $request->only('name', 'number', 'date_team', 'description');

        if ($request->hasFile('image')) {
            $data['image'] =
                $request->file('image')->store('teams', 'public');
        }

        Team::create($data);

        return redirect()->route('teams.index')->with('success', "Equipe ajoutée avec succès.");
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $team = Team::with(['goals.player', 'goals.competition'])->findOrFail($id);
        $goals = $team->goals;

        $competitions = Competition::where('home_team_id', $team->id)
            ->orWhere('away_team_id', $team->id)
            ->with(['homeTeam', 'awayTeam'])
            ->orderBy('date_match')
            ->get();

        $players = $team->players; // si tu veux afficher les joueurs aussi

        $goals = Goal::where('team_id', $team->id)
            ->with(['player', 'competition'])
            ->orderBy('minute')
            ->get();

        return view('teams.show', compact('team', 'competitions', 'players', 'goals'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $team = Team::find($id);
        return view('teams.edit', [
            'team' => $team,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|max:255|unique:teams,name,' . $id,
            'image' => 'nullable|image|max:2048',
        ]);

        $team = Team::findOrFail($id);
        $data = $request->only('name', 'number', 'date_team', 'description');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('teams', 'public');
        }

        $team->update($data);

        return redirect()->route('teams.index')->with('success', "Équipe mise à jour avec succès.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Team::find($id)->delete();
        return redirect()->route('teams.index')->with('success', "Equipe supprimée avec succès.");
    }
}
