@extends('layout.base')
@section('content')

    <h4 style="text-align: center">Détails du joueur</h4>


    <section class="play-section">
        <div class="photo-play">
            <a href="">
                @if ($player->photo)
                    <img src="{{ asset('storage/' . $player->photo) }}" alt="" width="200px" height="200px">
                @endif
            </a>
        </div>
        <div class="about-play">
            <h5>{{ $player->nom }} {{ $player->prenom }}</h5>
            <p>
                <b>E-mail :</b> {{ $player->email }}<br />
                <b>Sexe :</b> {{ $player->sexe }}<br />
                <b>Nationalité :</b> {{ $player->nationalite }}<br />
                <b>Position :</b> {{ $player->position }}<br />
                <b>Pied fort :</b> {{ $player->pied_fort }}<br />
                <b>Âge :</b> {{ $player->age }} ans<br />
                <b>Numero de maillot :</b> {{ $player->numero_maillot }}<br />
                <b>Taille :</b> {{ $player->taille }} cm<br />
                <b>Poids :</b> {{ $player->poids }} Kg<br />
                <b>Vitesse :</b> {{ $player->vitesse }} Km/h<br />
                <b>Equipe du joueur :</b> {{ $player->team ? $player->team->name : "Inconnue" }} <br />
            </p>
        </div>
    </section>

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