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

    <div class="create-match-section">
        <h4>Modifier un match</h4>

        <div class="create-match-section-content">
            <form action="{{ route('competitions.update', $competition->id) }}" method="POST">
                @csrf
                @method('PUT')


                <label for="home_team_id">Équipe à domicile</label>
                <select name="home_team_id" id="home_team_id" required>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}" {{ $competition->home_team_id == $team->id ? 'selected' : '' }}>
                            {{ $team->name }}
                        </option>
                    @endforeach
                </select> <br /> <br />

                <label for="away_team_id">Équipe à l’extérieur</label>
                <select name="away_team_id" id="away_team_id" required>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}" {{ $competition->away_team_id == $team->id ? 'selected' : '' }}>
                            {{ $team->name }}
                        </option>
                    @endforeach
                </select> <br /> <br />


                <label for="date_match">Date du match</label>
                <input type="date" name="date_match" value="{{ $competition->date_match }}" required> <br /> <br />


                <label for="heure_match" class="form-label">Heure du match</label>
                <input type="time" name="heure_match" value="{{ $competition->heure_match }}" required> <br /> <br />

                <label for="score_home_team">Score de l'équipe à domicile</label>
                <input type="number" name="score_home_team" id="score_home_team"
                    value="{{ $competition->score_home_team }}"> <br /> <br />

                <label for="score_away_team">Score de l'équipe à l'extérieur</label>
                <input type="number" name="score_away_team" id="score_away_team"
                    value="{{ $competition->score_away_team }}"> <br /> <br />


                <label for="status" class="form-label">Statut</label> <br /> <br />
                <select name="status" required>
                    @foreach (['à venir', 'en cours', 'terminé'] as $status)
                        <option value="{{ $status }}" {{ $competition->status == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select> <br /> <br />


                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button> <br /> <br />
                <a href="{{ route('competitions.index') }}" class="btn btn-secondary">← Retour</a> <br /> <br />
            </form>
        </div>
    </div>

@endsection