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

    <form action="{{ route('players.update', $player->id) }}" method="post" enctype="multipart/form-data">
        @csrf

        <div class="create-player-section">
            <h4>Modifier un joueur</h4>

            <div class="create-player-section-content">
                @method('PUT')
                <label for="nom">Nom</label>
                <input type="text" placeholder="Saisir le nom du joueur ..." value="{{ old('nom', $player->nom) }}"
                    name="nom" id="nom"  required/> <br /> <br />

                <label for="prenom">Prenom</label>
                <input type="text" placeholder="Saisir le prenom du joueur ..." value="{{ old('prenom', $player->prenom) }}"
                    name="prenom" id="prenom" required/> <br /> <br />

                <label for="email">E-mail</label>
                <input type="text" placeholder="Saisir l'email du joueur ..." value="{{ old('email', $player->email) }}"
                    name="email" id="email" required/> <br /> <br />

                <label for="male">Homme</label>
                <input type="radio" value="Homme" value="{{ old('sexe', $player->sexe) }}" id="male" name="sexe" required>
                <br />
                <br />
                <label for="female">Femme</label>
                <input type="radio" value="Femme" value="{{ old('sexe', $player->sexe) }}" id="female" name="sexe" required>
                <br /><br />

                <label for="nationalite">Nationalité</label>
                <input type="text" placeholder="Saisir la nationalité du joueur ..."
                    value="{{ old('nationalite', $player->nationalite) }}" name="nationalite" id="nationalite" required/> <br />

                <br />
                <label for="position">Poste</label>
                <select id="position" name="position" value="{{ old('position', $player->position) }}" required>
                    <option value="Gardien de but">Gardien de but</option>
                    <option value="Défenseur">Défenseur</option>
                    <option value="Millieu de terrain">Millieu de terrain</option>
                    <option value="Attaquant">Attaquant</option>
                </select>
                <br />
                <br />
                <label for="pied_fort">Pied fort</label>
                <select id="pied_fort" name="pied_fort" value="{{ old('pied_fort', $player->pied_fort) }}" required>
                    <option value="Gauche">Gauche</option>
                    <option value="Droite">Droite</option>
                </select>
                <br /><br />


                <label for="age">Âge</label>
                <input type="number" placeholder="Saisir l'âge du joueur ..." value="{{ old('age', $player->age) }}"
                    name="age" id="age" required/> <br /> <br />

                <label for="numero_maillot">Numéro de maillot</label>
                <input type="number" placeholder="Saisir le numero du joueur ..."
                    value="{{ old('numero_maillot', $player->numero_maillot) }}" name="numero_maillot"
                    id="numero_maillot" required/> <br /> <br />

                <label for="taille">Taille</label>
                <input type="number" placeholder="Saisir la taille du joueur ..."
                    value="{{ old('taille', $player->taille) }}" name="taille" id="taille" required/> <br /> <br />

                <label for="poids">Poids</label>
                <input type="number" placeholder="Saisir le poids du joueur ..." value="{{ old('poids', $player->poids) }}"
                    name="poids" id="poids" required/> <br /> <br />

                <label for="vitesse">Vitesse</label>
                <input type="number" placeholder="Saisir la vitesse du joueur ..."
                    value="{{ old('vitesse', $player->vitesse) }}" name="vitesse" id="vitesse" required/> <br /> <br />

                <label for="team_id">Équipe du joueur</label>
                <select id="team_id" name="team_id" required>
                    <option value="">Sélectionne ...</option>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}" {{  $player->team_id == $team->id ? 'selected' : '' }}>{{ $team->name }}</option>
                    @endforeach
                </select> <br /> <br />

                @if ($player->photo)
                    <div style="text-align: center;">
                        <p>Photo actuel :</p>
                        <img src="{{ asset('storage/' . $player->photo) }}" alt="Photo du joueur"
                            style="max-width: 150px; border-radius: 5px;">
                    </div> <br /> <br />
                @endif

                <label for="photo">Changer de photo</label>
                <input type="file" name="photo" id="photo" accept="image/*"> <br /> <br />
                <button type="submit">
                    Mettre à jour
                </button>
            </div>
        </div>
    </form>
@endsection