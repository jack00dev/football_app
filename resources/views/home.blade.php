@extends('layout.base')
@section('content')

    <style>
        body {
            background-image: url({{ asset('images/foot.jpg') }});
            background-size: cover;
            background-repeat: no-repeat;
        }
    </style>

    <h1 class="hero-title" style="color: blue">Vivez le foot en Live</h1>
    <br />
    <h4 class="hero-subtitle" style="color: rgb(255, 0, 166)">Ligue 1</h4>
    <br />
@endsection