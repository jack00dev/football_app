<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Football</title>
    <link rel="stylesheet" href="{{URL::asset('css/style.css')}}">
    <link rel="stylesheet" href="{{URL::asset('bootstrap/css/bootstrap.css')}}">
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        @if (Auth::check())
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('home')}}"><img src="{{ asset('images/logo_ligue.jpeg') }}" alt="logo"
                        class="logo-image"></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">Acceuil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('teams.index') }}">Equipe</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('competitions.index') }}">Match</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('players.index') }}">Joueur</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('goals.index') }}">Score</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('ligue')}}">Ligue 1</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('match')}}">Liste des matchs</a>
                        </li>
                    </ul>
                    <button class="btn btn-outline-success" type="submit">
                        <a href="{{ route('logout')}}">
                            Déconnexion
                        </a>
                    </button>
                </div>
            </div>
        @else
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('home')}}"><img src="{{ asset('images/logo_ligue.jpeg') }}" alt="logo"
                        class="logo-image"></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="{{ route('home')}}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('ligue')}}">Ligue 1</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('match')}}">Liste des matchs</a>
                        </li>
                    </ul>
                    <form class="d-flex" role="search">
                        <button class="btn btn-outline-success" type="submit">
                            <a href="{{ route('login')}}">
                                Se connecter
                            </a>
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </nav>

    @yield('content')
    <script src="bootstrap/js/bootstrap.js"></script>
</body>

</html>