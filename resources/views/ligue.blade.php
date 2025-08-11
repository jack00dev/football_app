@extends('layout.base')
@section('content')
    <h1 class="hero-title">Parcourir toutes<br />les équipes</h1>
    <br />
    <h4 class="hero-subtitle">Parcourez la liste de toutes les équipes participant au championnat de Ligue 1</h4>
    <br />

    <section class="team-section">
        @foreach ($teams as $team)
            <div class="team-section-content">
                <div class="team-logo">
                    <a href="">
                    @if ($team->image)
                        <img src="{{ asset('storage/' . $team->image) }}" alt="" class="club">
                    @endif
                    </a>
                </div>
                <h5>{{ $team->name }}</h5>
                <p>Année de création: {{ $team->date_team }}<br />Nombre de joueurs: {{ $team->number }} joueurs</p>
                <a href="{{ route('teams.show', ['team' => $team->id]) }}">
                    <button class="info">Détails de l'équipe</button>
                </a>
            </div>
        @endforeach
    </section>
@endsection