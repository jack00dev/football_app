@extends('layout.base')
@section('content')

    <h4 class="link-create-team">
        <a href="{{ route('teams.create')}}">
            Créer une équipe
        </a>
    </h4>


    @if ($message = Session::get('success'))
        <p>
            {{ $message }}
        </p>
    @endif

    <div class="teams-section">
        @foreach ($teams as $team)

            <div class="teams-section-content">
                <div class="team-logo">
                    @if ($team->image)
                        <img src="{{ asset('storage/' . $team->image) }}" alt="" width="200px" height="200px">
                    @endif
                </div>
                <div class="team-info">
                    <b>Nom :</b> {{ $team->name }}<br />
                    <b>Nombre de joueurs :</b> {{ $team->number }} <b> joueurs</b> <br />
                    <b>Date de création :</b> {{ $team->date_team }} <br />
                </div>

                <div class="team-detail">
                    <a href="{{ route('teams.show', $team->id) }}" class="button-detail">
                        Détails
                    </a> |
                    <a href="{{ route('teams.edit', $team->id) }}" class="button-edit">
                        Modifier
                    </a> |
                    <form action="{{ route('teams.destroy', $team->id) }}" method="post"
                        onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer cette équipe ? Cette action sera irréversible !')">
                        @csrf

                        @method('DELETE')
                        <button type="submit">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>

        @endforeach
    </div>
@endsection