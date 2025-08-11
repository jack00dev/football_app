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

    <div class="create-match-section">
        <h4>Créer un match</h4>

        <div class="create-match-section-content">

            <form action="{{ route('competitions.store') }}" method="POST">
                @csrf

                <label for="home_team_id">Équipe à domicile</label>
                <select id="home_team_id" name="home_team_id" required>
                    <option value="">Sélectionne ...</option>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </select> <br /> <br />

                <label for="away_team_id">Équipe à l’extérieur</label>
                <select id="away_team_id" name="away_team_id" required>
                    <option value="">Sélectionne ...</option>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </select> <br /> <br />


                <label for="date_match">Date</label>
                <input type="date" name="date_match" required> <br /> <br />

                <label for="heure_match">Heure</label>
                <input type="time" name="heure_match" required> <br /> <br />

                <label for="score_home_team">Score de l'équipe à domicile</label>
                <input type="number" name="score_home_team" id="score_home_team"> <br /> <br />

                <label for="score_away_team">Score de l'équipe à l'extérieur</label>
                <input type="number" name="score_away_team" id="score_away_team"> <br /> <br />

                <label for="status">Statut</label>
                <select name="status" required>
                    <option value="à venir">À venir</option>
                    <option value="en cours">En cours</option>
                    <option value="terminé">Terminé</option>
                </select> <br /> <br />

                <button type="submit" class="btn btn-primary">Ajouter le match</button> <br /> <br />
                <a href="{{ route('competitions.index') }}" class="btn btn-secondary">Retour</a> <br /> <br />
            </form>
        </div>
    </div>
@endsection