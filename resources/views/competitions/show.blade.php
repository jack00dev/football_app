@extends('layout.base')
@section('content')
    <h4 style="text-align: center">Détails du match</h4>

    <div class="matchs">
    <div class="table-matchs">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Équipe à domicile</th>
                    <th scope="col"></th>
                    <th scope="col">Équipe à l’extérieur</th>
                    <th scope="col">Date</th>
                    <th scope="col">Heure</th>
                    <th scope="col">Score</th>
                    <th scope="col">Statut</th>
                </tr>
            </thead>
            <tbody class="table-group-divider">
                <tr>
                    <th scope="row">{{ $competition->id }}</th>
                    <td>
                        <a href="">
                            @if ($competition->homeTeam && $competition->homeTeam->image)
                                <img src="{{ asset('storage/' . $competition->homeTeam->image) }}" alt="" width="20px"
                                    height="20px">
                            @endif
                        </a>
                        <b> {{ $competition->homeTeam->name ?? 'Inconnue' }} </b>
                    </td>
                    <td>VS</td>
                    <td>
                        <a href="">
                            @if ($competition->awayTeam && $competition->awayTeam->image)
                                <img src="{{ asset('storage/' . $competition->awayTeam->image) }}" alt="" width="20px"
                                    height="20px">
                            @endif
                        </a>
                        <b> {{ $competition->awayTeam->name ?? 'Inconnue' }} </b>
                    </td>
                    <td>
                        {{ \Carbon\Carbon::parse($competition->date_match)->format('d/m/Y') }}
                    </td>
                    <td>
                        {{ \Carbon\Carbon::parse($competition->heure_match)->format('H:i') }}
                    </td>
                    <td>
                        {{ $competition->score_home_team }} : {{ $competition->score_away_team }}
                    </td>
                    <td>
                        <span>{{ ucfirst($competition->status) }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    </div>


    <h5 style="text-align: center">Liste des buts</h5>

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
                                    <img src="{{ asset('storage/' . $goal->player->photo) }}" alt="" width="30px" height="30px"
                                        style="border-radius: 50%;">
                                @endif
                                {{ $goal->player ? $goal->player->nom . ' ' . $goal->player->prenom : 'Joueur inconnu' }}
                            </td>
                            <td>
                                @if ($goal->team && $goal->team->image)
                                    <img src="{{ asset('storage/' . $goal->team->image) }}" alt="" width="30px" height="30px"
                                        style="border-radius: 10px">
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
                </table>
            </div> <br />
        </div>
    @endforeach
@endsection