<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CompetitionController extends Controller
{
    public function index()
    {
        $competitions = Competition::with(['homeTeam', 'awayTeam'])->get();
        return view('competitions.index', compact('competitions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $competitions = Competition::with(['homeTeam', 'awayTeam'])->get();
        $teams = Team::all();

        return view('competitions.create', compact('competitions', 'teams'));
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'home_team_id' => 'required|exists:teams,id|different:away_team_id',
            'away_team_id' => 'required|exists:teams,id',
            'date_match' => 'required|date',
            'heure_match' => 'required|date_format:H:i',
            'score_home_team' => 'nullable|integer|min:0',
            'score_away_team' => 'nullable|integer|min:0',
            'status' => 'required|in:à venir,en cours,terminé',
        ], [
            'home_team_id.different' => 'Les deux équipes doivent être différentes.',
            'heure_match.date_format' => 'L’heure doit être au format HH:MM.',
        ]);

        
        $data = $request->only([
            'home_team_id',
            'away_team_id',
            'date_match',
            'heure_match',
            'score_home_team',
            'score_away_team',
            'status',
        ]);

        Competition::create($data);

        return redirect()->route('competitions.index')->with('success', 'Match ajouté avec succès.');
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $competition = Competition::with(['goals.player', 'goals.team'])->findOrFail($id);

        $goals = $competition->goals;

        return view('competitions.show', compact('competition', 'goals'));
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $competition = Competition::findOrFail($id);
        $teams = Team::all(); // ou Team::orderBy('name')->get();

        return view('competitions.edit', compact('competition', 'teams'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'home_team_id' => 'required|exists:teams,id|different:away_team_id',
            'away_team_id' => 'required|exists:teams,id',
            'date_match' => 'required|date',
            'heure_match' => 'required|date_format:H:i',
            'score_home_team' => 'nullable|integer|min:0',
            'score_away_team' => 'nullable|integer|min:0',
            'status' => 'required|in:à venir,en cours,terminé',
        ], [
            'home_team_id.different' => 'Les deux équipes doivent être différentes.',
            'heure_match.date_format' => 'L’heure doit être au format HH:MM.',
        ]);


        $competition = Competition::findOrFail($id);
        if ($competition->status === 'terminé') {
            return back()->with('error', 'Impossible de modifier un match déjà terminé.');
        }


        $data = $request->only([
            'home_team_id',
            'away_team_id',
            'date_match',
            'heure_match',
            'score_home_team',
            'score_away_team',
            'status',
        ]);



        $competition->update($data);

        return back()->with('success', 'Match mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Competition::find($id)->delete();
        return redirect()->route('competitions.index')->with('success', "Match supprimée avec succès.");
    }
}
