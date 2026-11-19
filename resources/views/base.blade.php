<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yōkaipedia</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('yokai.css') }}">
</head>
<body>
<nav>
    <ul>
        <li><a href="{{ route('yokais.index') }}">Bestiaire</a></li>
        @auth
            @if(auth()->user()->role?->nom === 'admin')
                <li><a href="{{ route('admin.yokais.index') }}">Administration</a></li>
            @endif
            <li class="nav-right">{{ auth()->user()->nom }}</li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn">Déconnexion</button>
                </form>
            </li>
        @else
            <li class="nav-right">
                <a href="{{ route('login') }}" class="btn">Se connecter</a>
            </li>
        @endauth
    </ul>
</nav>
<main>
    <section>
        @yield('content')
    </section>
</main>
<footer>
    Yōkaipedia
</footer>
</body>
</html>
