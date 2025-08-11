<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $players = Player::all();
        return view('players.index', [
            'players' => $players,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teams = Team::all();
        return view('players.create', compact('teams'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'numero_maillot' => 'required|integer|min:1',
        ]);

        $data = $request->only([
            'nom',
            'prenom',
            'email',
            'sexe',
            'nationalite',
            'position',
            'pied_fort',
            'age',
            'numero_maillot',
            'taille',
            'poids',
            'vitesse',
            'team_id'
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('players', 'public');
        }

        Player::create($data);

        return redirect()->route('players.index')->with('success', 'Joueur ajouté avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $player = Player::with(['goals.team', 'goals.competition'])->findOrFail($id);

        $goals = $player->goals;

        return view('players.show', compact('player', 'goals'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Player $player)
    {
        $teams = Team::all();

        return view('players.edit', compact('player', 'teams'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nom' => 'required|max:255',
            'photo' => 'nullable|image|max:2048',
            'email' => 'required|email|unique:players,email,' . $id,
            'team_id' => 'required|exists:teams,id',
        ]);

        $player = Player::findOrFail($id);

        $data = $request->only(
            'nom',
            'prenom',
            'email',
            'sexe',
            'nationalite',
            'position',
            'pied_fort',
            'age',
            'numero_maillot',
            'taille',
            'poids',
            'vitesse',
            'team_id'
        );

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('players', 'public');
        }

        $player->update($data);

        return redirect()->route('players.index')->with('success', "Joueur mis à jour avec succès.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Player::find($id)->delete();
        return redirect()->route('players.index')->with('success', "Joueur supprimée avec succès.");
    }
}
