@extends('layout.base')
@section('content')

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($message = Session::get('success'))
        <p>
            {{ $message }}
        </p>
    @endif

    <h2 style="text-align: center">Modifier le but</h2>
    <div style="padding: 20px; place-items: center;">
        <div
            style="background-color: rgb(42, 42, 247); padding: 10px; border-radius: 5px; border: 1px solid black; color: white; max-width: 500px;">
            <form action="{{ route('goals.update', $goal) }}" method="POST">
                @csrf
                @method('PUT')

                <label>Match</label>
                <select name="competition_id" required>
                    @foreach ($competitions as $competition)
                        <option value="{{ $competition->id }}" {{ $goal->competition_id == $competition->id ? 'selected' : '' }}>
                            {{ $competition->homeTeam->name }} VS {{ $competition->awayTeam->name }}
                        </option>
                    @endforeach
                </select> <br /> <br />

                <label>Équipe</label>
                <select name="team_id" required>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}" {{ $goal->team_id == $team->id ? 'selected' : '' }}>
                            {{ $team->name }}
                        </option>
                    @endforeach
                </select> <br /> <br />

                <label>Joueur</label>
                <select name="player_id" required>
                    @foreach ($players as $player)
                        <option value="{{ $player->id }}" {{ $goal->player_id == $player->id ? 'selected' : '' }}>
                            {{ $player->nom }} {{ $player->prenom }}
                        </option>
                    @endforeach
                </select> <br /> <br />

                <label>Passeur (optionnel)</label>
                <select name="assist_player_id">
                    <option value="">-- Aucun --</option>
                    @foreach ($players as $player)
                        <option value="{{ $player->id }}" {{ $goal->assist_player_id == $player->id ? 'selected' : '' }}>
                            {{ $player->nom }} {{ $player->prenom }}
                        </option>
                    @endforeach
                </select> <br /> <br />

                <label>Minute</label>
                <input type="number" name="minute" value="{{ $goal->minute }}" min="0" max="120" required> <br /> <br />

                <label>Mi-temps</label>
                <select name="half">
                    <option value="1" {{ $goal->half == 1 ? 'selected' : '' }}>1ère</option>
                    <option value="2" {{ $goal->half == 2 ? 'selected' : '' }}>2ème</option>
                </select> <br /> <br />

                <label>Prolongations</label>
                <select name="extra_time">
                    <option value="0" {{ !$goal->extra_time ? 'selected' : '' }}>Non</option>
                    <option value="1" {{ $goal->extra_time ? 'selected' : '' }}>Oui</option>
                </select> <br /> <br />

                <label>Temps additionnel</label>
                <select name="stoppage_time">
                    <option value="0" {{ !$goal->stoppage_time ? 'selected' : '' }}>Non</option>
                    <option value="1" {{ $goal->stoppage_time ? 'selected' : '' }}>Oui</option>
                </select> <br /> <br />

                <label>Type de but</label>
                <select name="type">
                    @foreach (['normal', 'penalty', 'own_goal', 'free_kick', 'header'] as $type)
                        <option value="{{ $type }}" {{ $goal->type == $type ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select> <br /> <br />

                <label>URL vidéo (optionnel)</label>
                <input type="url" name="video_url" value="{{ $goal->video_url }}"> <br /> <br />

                <button type="submit">Mettre à jour</button> <br />
            </form>
        </div>
    </div>
@endsection