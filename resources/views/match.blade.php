@extends('layout.base')
@section('content')
    <h1 class="hero-title">Parcourir tous les<br />matchs prévus</h1>
    <br />
    <h4 class="hero-subtitle">Parcourez la liste de tous les matchs prévus des<br />équipes participant au championnat de
        Ligue 1</h4>
    <br />

    <section class="match-section">
        @foreach ($competitions as $competition)
            <div class="match-section-info">
                <div class="match-section-content">
                    <div class="match-equipe">
                        <div class="equipe-logo">
                            <a href="">
                                @if ($competition->homeTeam && $competition->homeTeam->image)
                                    <img src="{{ asset('storage/' . $competition->homeTeam->image) }}" alt="team" class="equipe">
                                @endif
                            </a>
                        </div>
                        <div class="equipe-name">
                            <h6> {{ $competition->homeTeam->name ?? 'Inconnue' }} </h6>
                        </div>
                    </div>
                    <div class="score">
                        <h6 style="color: blue">{{ $competition->score_home_team }} : {{ $competition->score_away_team }}</h6>
                    </div>
                    <div class="match-equipe">
                        <div class="equipe-logo">
                            <a href="">
                                @if ($competition->awayTeam && $competition->awayTeam->image)
                                    <img src="{{ asset('storage/' . $competition->awayTeam->image) }}" alt="team" class="equipe">
                                @endif
                            </a>
                        </div>
                        <div class="equipe-name">
                            <h6> {{ $competition->awayTeam->name ?? 'Inconnue' }} </h6>
                        </div>
                    </div>
                </div>
                <p>Date du match : {{ \Carbon\Carbon::parse($competition->date_match)->format('d/m/Y') }} | {{ \Carbon\Carbon::parse($competition->heure_match)->format('H:i') }} </p>
                <p>{{ ucfirst($competition->status) }}</p>
            </div>
        @endforeach
    </section>
@endsection