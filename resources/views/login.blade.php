@extends('base')

@section('content')
    <h1>Connexion</h1>
    <hr>

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <p>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
            <br><strong>{{ $message }}</strong>
            @enderror
        </p>

        <p>
            <label for="password">Mot de passe</label><br>
            <input type="password" id="password" name="password" required>
            @error('password')
            <br><strong>{{ $message }}</strong>
            @enderror
        </p>

        <button type="submit">Se connecter</button>
    </form>
@endsection
