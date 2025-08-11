@extends('layout.base')
@section('content')

    <style>
        body {
            background-image: url({{ asset('images/ligue.jpeg') }});
            background-size: cover;
            background-repeat: no-repeat;
        }
    </style>

    <h1 class="hero-title" style="color: white">Welcome</h1>
    <br />
    <h4 class="hero-subtitle" style="color: rgb(255, 0, 166)">Administrator</h4>
    <br />
@endsection