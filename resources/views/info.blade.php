@extends('layout.base')
@section('content')
    <h4 style="text-align: center">Détails de l' équipe</h4>

    <section class="club-section">
        <div class="logo-club">
            <a href="">
                @if ($team->image)
                    <img src="{{ asset('storage/' . $team->image) }}" alt="" width="200px" height="200px">
                @endif
            </a>
        </div>
        <div class="about-club">
            <h5>{{ $team->name }}</h5>
            <p>Année de création: {{ $team->date_team }}<br />Nombre de joueurs: {{ $team->number }} joueurs</p>
            <p>
                {{ $team->description }}
            </p>
        </div>
    </section>

    <h4 style="text-align: center">Les joueurs de l' équipe</h4>

    <div>
        <div class="players-section">
            @foreach ($players as $player)
                <div class="players-section-content">
                    <div class="player-photo">
                        @if ($player->photo)
                            <img src="{{ asset('storage/' . $player->photo) }}" alt="" width="150px">
                        @endif
                    </div>
                    <div class="player-info">
                        <b>Nom :</b> {{ $player->nom }}<br />
                        <b>Prenom :</b> {{ $player->prenom }}<br />
                        <b>Nationalité :</b> {{ $player->nationalite }}<br />
                        <b>Position :</b> {{ $player->position }}<br />
                        <b>Âge :</b> {{ $player->age }} ans<br />
                        <b>Numero de maillot :</b> {{ $player->numero_maillot }}<br />
                        <b>Equipe du joueur :</b> {{ $player->team ? $player->team->name : "Inconnue" }} <br />
                    </div>

                    <div class="player-detail">
                        <a href="{{ route('players.show', $player->id) }}" class="button-detail">
                            Détails
                        </a> |
                    </div>
                </div>
            @endforeach
        </div>

        <h4 style="text-align: center">Les matchs de l' équipe</h4>

        <div>
            @foreach ($competitions as $competition)


                <div style="place-items: center;">
                    <div style="max-width: 500px; text-align: center; border: 2px solid black; border-radius: 2px;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Équipe à domicile</th>
                                    <th scope="col"></th>
                                    <th scope="col">Équipe à l’extérieur</th>
                                </tr>
                            </thead>
                            <tbody class="table-group-divider">
                                <tr>
                                    <th scope="row">{{ $competition->id }}</th>
                                    <td>
                                        <a href="">
                                            @if ($competition->homeTeam && $competition->homeTeam->image)
                                                <img src="{{ asset('storage/' . $competition->homeTeam->image) }}" alt=""
                                                    width="50px" height="50px">
                                            @endif
                                        </a>
                                        <b> {{ $competition->homeTeam->name ?? 'Inconnue' }} </b>
                                    </td>
                                    <td>VS</td>
                                    <td>
                                        <a href="">
                                            @if ($competition->awayTeam && $competition->awayTeam->image)
                                                <img src="{{ asset('storage/' . $competition->awayTeam->image) }}" alt=""
                                                    width="50px" height="50px">
                                            @endif
                                        </a>
                                        <b> {{ $competition->awayTeam->name ?? 'Inconnue' }} </b>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <th scope="row"></th>
                                <td>
                                    <a href="{{ route('competitions.show', $competition->id) }}" class="button-detail">
                                        Détails
                                    </a>
                                </td>
                            </tfoot>
                        </table>
                    </div> <br />
                </div>

            @endforeach
        </div>

        <h4 style="text-align: center">Liste des buts</h4>

        <div>
            @foreach ($goals as $goal)
                <div style="place-items: center;">
                    <div style="max-width: 500px; text-align: center; border: 2px solid black; border-radius: 2px;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Joueur</th>
                                    <th scope="col">Équipe</th>
                                    <th scope="col">Minute</th>
                                    <th scope="col">Type</th>
                                </tr>
                            </thead>
                            <tbody class="table-group-divider">
                                <tr>
                                    <td>
                                        @if ($goal->player && $goal->player->photo)
                                            <img src="{{ asset('storage/' . $goal->player->photo) }}" alt="" width="30px"
                                                height="30px" style="border-radius: 50%;">
                                        @endif
                                        {{ $goal->player ? $goal->player->nom . ' ' . $goal->player->prenom : 'Joueur inconnu' }}
                                    </td>
                                    <td>
                                        @if ($goal->team && $goal->team->image)
                                            <img src="{{ asset('storage/' . $goal->team->image) }}" alt="" width="30px"
                                                height="30px" style="border-radius: 10px">
                                        @endif
                                        {{ $goal->team ? $goal->team->name : 'Équipe inconnue' }}
                                    </td>
                                    </td>
                                    <td>
                                        {{ $goal->minute }}'
                                    </td>
                                    <td>
                                        {{ ucfirst($goal->type) }}
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <th scope="row"></th>
                                <td>
                                    <a href="{{ route('goals.show', $goal) }}">Détails</a>
                                </td>
                            </tfoot>
                        </table>
                    </div> <br />
                </div>
            @endforeach
        </div>
@endsection