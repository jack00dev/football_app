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

    <form action="{{ route('players.store') }}" method="post" enctype="multipart/form-data">
        @csrf

        <div class="create-player-section">

            <h4>Créer un joueur</h4>

            <div class="create-player-section-content">
                <label for="nom">Nom</label>
                <input type="text" placeholder="Saisir le nom du joueur ..." name="nom" id="nom" required/> <br /> <br />

                <label for="prenom">Prenom</label>
                <input type="text" placeholder="Saisir le prenom du joueur ..." name="prenom" id="prenom" required/> <br /> <br />

                <label for="email">E-mail</label>
                <input type="text" placeholder="Saisir l'email du joueur ..." name="email" id="email" required/> <br /> <br />

                <label for="male">Homme</label>
                <input type="radio" value="Homme" id="male" name="sexe" required>
                <br />
                <br />
                <label for="female">Femme</label>
                <input type="radio" value="Femme" id="female" name="sexe" required>
                <br /><br />

                <label for="nationalite">Nationalité</label>
                <input type="text" placeholder="Saisir la nationalite du joueur ..." name="nationalite" id="nationalite" required/>
                <br /><br />

                <label for="position">Poste</label>
                <select id="position" name="position" required>
                    <option value="Gardien de but">Gardien de but</option>
                    <option value="Défenseur">Défenseur</option>
                    <option value="Millieu de terrain">Millieu de terrain</option>
                    <option value="Attaquant">Attaquant</option>
                </select>
                <br />
                <br />
                <label for="pied_fort">Pied fort</label>
                <select id="pied_fort" name="pied_fort" required>
                    <option value="Gauche">Gauche</option>
                    <option value="Droite">Droite</option>
                </select>
                <br /><br />


                <label for="age">Âge</label>
                <input type="number" placeholder="Saisir l'âge du joueur ..." name="age" id="age" required/> <br /><br />

                <label for="numero_maillot">Numéro de maillot</label>
                <input type="number" placeholder="Saisir le numéro du joueur ..." name="numero_maillot" id="numero_maillot" required/>
                <br /> <br />

                <label for="taille">Taille</label>
                <input type="number" placeholder="Saisir la taille du joueur ..." name="taille" id="taille" required/> <br /> <br />

                <label for="poids">Poids</label>
                <input type="number" placeholder="Saisir le poids du joueur ..." name="poids" id="poids" required/> <br /> <br />

                <label for="vitesse">Vitesse</label>
                <input type="number" placeholder="Saisir la vitesse du joueur ..." name="vitesse" id="vitesse" required/> <br />
                <br />

                <label for="team_id">Équipe du joueur</label>
                <select id="team_id" name="team_id" required>
                    <option value="">Sélectionne ...</option>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </select> <br /> <br />

                <label for="photo">Photo</label>
                <input type="file" name="photo" id="photo" accept="image/*" required> <br /> <br />

                <button type="submit">
                    Soumettre
                </button>
            </div>
        </div>
    </form>
@endsection