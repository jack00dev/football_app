@extends('layout.base')
@section('content')

    <h4 class="link-create-player">
        <a href="{{ route('players.create')}}">
            Créer un joueur
        </a>
    </h4>

    @if ($message = Session::get('success'))
        <p>
            {{ $message }}
        </p>
    @endif

    <div class="players-section">
        @foreach ($players as $player)
            <div class="players-section-content">
                <div class="player-photo">
                    @if ($player->photo)
                        <img src="{{ asset('storage/' . $player->photo) }}" alt="" width="150px">
                    @endif
                </div>
                <div class="player-info">
                    <b>{{ $player->nom }}</b> <br />
                    <b>{{ $player->prenom }}</b><br />
                </div>

                <div class="player-detail">
                    <a href="{{ route('players.show', $player->id) }}" class="button-detail">
                        Détails
                    </a>
                    <a href="{{ route('players.edit', $player->id) }}" class="button-edit">
                        Modifier
                    </a>
                    <form action="{{ route('players.destroy', $player->id) }}" method="post"
                        onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer cette joueur ? Cette action sera irréversible !')">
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