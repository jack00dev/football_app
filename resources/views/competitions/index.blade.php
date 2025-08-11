@extends('layout.base')
@section('content')

    <h4 style="text-align: center">
        <a href="{{ route('competitions.create')}}" style="text-decoration: none">
            Créer un match
        </a>
    </h4>


    @if ($message = Session::get('success'))
        <p>
            {{ $message }}
        </p>
    @endif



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
                                        <img src="{{ asset('storage/' . $competition->homeTeam->image) }}" alt="" width="50px"
                                            height="50px">
                                    @endif
                                </a>
                                <b> {{ $competition->homeTeam->name ?? 'Inconnue' }} </b>
                            </td>
                            <td>VS</td>
                            <td>
                                <a href="">
                                    @if ($competition->awayTeam && $competition->awayTeam->image)
                                        <img src="{{ asset('storage/' . $competition->awayTeam->image) }}" alt="" width="50px"
                                            height="50px">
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
                        <td>
                            <a href="{{ route('competitions.edit', $competition->id) }}" class="button-edit">
                                Modifier
                            </a>
                        </td>
                        <td>
                            <form action="{{ route('competitions.destroy', $competition->id) }}" method="post"
                                onsubmit="return confirm('Êtes-vous sûr(e) de vouloir supprimer cette match ? Cette action sera irréversible !')">
                                @csrf

                                @method('DELETE')
                                <button type="submit">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tfoot>
                </table>
            </div> <br />
        </div>
    @endforeach

@endsection