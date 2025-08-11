@extends('layout.base')
@section('content')
    <h2 style="text-align: center">Détails du but</h2>

    <div style="place-items: center">
        <div style="padding: 20px; background-color: rgb(0, 72, 255); color: white; border-radius: 10px;">
            <ul style="list-style-type: none">
                <li><strong>Match :</strong> {{ $goal->competition->homeTeam->name }} VS
                    {{ $goal->competition->awayTeam->name }}
                </li>
                <li><strong>Équipe :</strong> {{ $goal->team->name }}</li>
                <li><strong>Joueur :</strong> {{ $goal->player->nom }} {{ $goal->player->prenom }}</li>
                @if ($goal->assistPlayer)
                    <li><strong>Passeur :</strong> {{ $goal->assistPlayer->nom }} {{ $goal->assistPlayer->prenom }}</li>
                @endif
                <li><strong>Minute :</strong> {{ $goal->minute }}'</li>
                <li><strong>Mi-temps :</strong> {{ $goal->half == 1 ? '1ère' : '2ème' }}</li>
                <li><strong>Prolongations :</strong> {{ $goal->extra_time ? 'Oui' : 'Non' }}</li>
                <li><strong>Temps additionnel :</strong> {{ $goal->stoppage_time ? 'Oui' : 'Non' }}</li>
                <li><strong>Type :</strong> {{ ucfirst($goal->type) }}</li>
                @if ($goal->video_url)
                    <li><strong>Vidéo :</strong> <a href="{{ $goal->video_url }}" target="_blank" style="color: white">Voir</a></li>
                @endif
            </ul>

        </div>
    </div>

    {{-- <div style="place-items: center;">
        <div style="max-width: 500px; text-align: center; border: 2px solid black; border-radius: 2px;">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Match</th>
                        <th scope="col">Joueur</th>
                        <th scope="col">Équipe</th>
                        <th scope="col">Minute</th>
                        <th scope="col">Type</th>
                        <th scope="col">Mi-temps</th>
                        <th scope="col">Prolongations</th>
                        <th scope="col">Temps additionnel</th>
                        <th scope="col">Vidéo</th>
                    </tr>
                </thead>
                <tbody class="table-group-divider">
                    <tr>
                        <td>
                            {{ $goal->competition->homeTeam->name }} VS
                            {{ $goal->competition->awayTeam->name }}
                        </td>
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
                        <td>
                            {{ $goal->half == 1 ? '1ère' : '2ème' }}
                        </td>
                        <td>
                            {{ $goal->extra_time ? 'Oui' : 'Non' }}
                        </td>
                        <td>
                            {{ $goal->stoppage_time ? 'Oui' : 'Non' }}
                        </td>
                        <td>
                            @if ($goal->video_url)
                                <a href="{{ $goal->video_url }}" target="_blank">Voir</a>
                            @endif
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <th scope="row"></th>
                    <td>
                        <a href="{{ route('goals.edit', $goal) }} ">Modifier</a>
                    </td>
                    <td>
                        <a href="{{ route('goals.index') }}">Retour à la liste</a>
                    </td>
                </tfoot>
            </table>
        </div> <br />
    </div> --}}
@endsection