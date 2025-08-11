@extends('layout.base')
@section('content')

    <h4 style="text-align: center">
        <a href="{{ route('goals.create')}}">
            Créer un but
        </a>
    </h4>

    @if ($message = Session::get('success'))
        <p>
            {{ $message }}
        </p>
    @endif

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
                                    <img src="{{ asset('storage/' . $goal->team->image) }}" alt="" width="30px" height="30px" style="border-radius: 10px">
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
                        <td>
                            <a href="{{ route('goals.edit', $goal) }}">Modifier</a>
                        </td>
                        <td>
                            <form action="{{ route('goals.destroy', $goal) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tfoot>
                </table>
            </div> <br />
        </div>
    @endforeach
@endsection