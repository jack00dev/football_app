@extends('layout.base')
@section('content')

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('teams.store') }}" method="post" enctype="multipart/form-data">
        @csrf

        <div class="create-team-section">
            <h4>Créer une équipe</h4>

            <div class="create-team-section-content">
                <label for="name">Nom</label>
                <input type="text" placeholder="Saisir le nom de l'équipe ..." name="name" id="name" required/><br /><br />

                <label for="number">Nombre de joueurs</label>
                <input type="number" placeholder="Saisir le nombre de joueurs ..." name="number" id="number" required/><br /><br />

                <label for="date_team">Date de création</label>
                <input type="date" name="date_team" id="date_team" required> <br /><br />

                <label for="description">Description</label>
                <textarea name="description" id="description" cols="30" rows="5">{{ old('description') }}</textarea>
                <br /><br />

                <label for="image">Logo</label>
                <input type="file" name="image" id="image" accept="image/*" required><br /><br />

                <button type="submit">
                    Soumettre
                </button>
            </div>
        </div>
    </form>
@endsection