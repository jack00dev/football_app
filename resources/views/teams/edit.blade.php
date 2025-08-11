@extends('layout.base')
@section('content')

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($message = Session::get('success'))
        <p>
            {{ $message }}
        </p>
    @endif

    <form action="{{ route('teams.update', $team->id) }}" method="post" enctype="multipart/form-data">
        @csrf

        <div class="create-team-section">
            <h4 style="text-align: center">Modifier une équipe</h4>

            <div class="create-team-section-content">
            @method('PUT')
            <label for="name">Nom</label>
            <input type="text" placeholder="Saisir le nom de l'équipe ..." value="{{ old('name', $team->name) }}"
                name="name" id="name" required/> <br /> <br />

            <label for="number">Nombre de joueurs</label>
            <input type="number" placeholder="Saisir le nombre de joueurs ..." value="{{ old('number', $team->number) }}"
                name="number" id="number" required/> <br /> <br />

            <label for="date_team">Date de création</label>
            <input type="date" name="date_team" id="date_team" value="{{ old('date_team', $team->date_team) }}" required> <br /> <br />

            <label for="description">Description</label>
            <textarea name="description" id="description" cols="30" rows="5">{{ $team->description }}</textarea> <br /> <br />

            @if ($team->image)
                <div style="text-align: center;">
                    <p>Logo actuel :</p>
                    <img src="{{ asset('storage/' . $team->image) }}" alt="Logo de l'équipe" style="max-width: 150px; border-radius: 5px;">
                </div> <br /> <br />
            @endif
            <label for="image">Changer le logo</label>
            <input type="file" name="image" id="image" accept="image/*"> <br /> <br />
            <button type="submit">
                Mettre à jour
            </button>
            </div>
        </div>
    </form>
@endsection