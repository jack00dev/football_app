@extends('layout.base')
@section('content')

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h4 style="text-align: center">Ajouter un but</h4>

    <div style="padding: 20px; place-items: center;">
        <div style="background-color: rgb(42, 42, 247); padding: 10px; border-radius: 5px; border: 1px solid black; color: white; max-width: 500px;">
            <form action="{{ route('goals.store') }}" method="POST">
                @csrf

                <label>Match</label>
                <select name="competition_id" required>
                    @foreach ($competitions as $competition)
                        <option value="{{ $competition->id }}">{{ $competition->homeTeam->name }} VS
                            {{ $competition->awayTeam->name }}
                        </option>
                    @endforeach
                </select> <br /> <br />

                <label>Équipe</label>
                <select name="team_id" required>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </select> <br /> <br />

                <label>Joueur</label>
                <select name="player_id" required>
                    @foreach ($players as $player)
                        <option value="{{ $player->id }}">{{ $player->nom }} {{ $player->prenom }}</option>
                    @endforeach
                </select> <br /> <br />

                <label>Passeur (optionnel)</label>
                <select name="assist_player_id">
                    <option value="">-- Aucun --</option>
                    @foreach ($players as $player)
                        <option value="{{ $player->id }}">{{ $player->nom }} {{ $player->prenom }}</option>
                    @endforeach
                </select> <br /> <br />

                <label>Minute</label>
                <input type="number" name="minute" min="0" max="120" required> <br /> <br />

                <label>Mi-temps</label>
                <select name="half">
                    <option value="1">1ère</option>
                    <option value="2">2ème</option>
                </select> <br /> <br />

                <label>Prolongations</label>
                <select name="extra_time">
                    <option value="0">Non</option>
                    <option value="1">Oui</option>
                </select> <br /> <br />

                <label>Temps additionnel</label>
                <select name="stoppage_time">
                    <option value="0">Non</option>
                    <option value="1">Oui</option>
                </select> <br /> <br />

                <label>Type de but</label>
                <select name="type">
                    @foreach (['normal', 'penalty', 'own_goal', 'free_kick', 'header'] as $type)
                        <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                    @endforeach
                </select> <br /> <br />

                <label>URL vidéo (optionnel)</label>
                <input type="url" name="video_url"> <br /> <br />

                <button type="submit">Créer le but</button> <br /> 
            </form>
        </div>
    </div>
@endsection