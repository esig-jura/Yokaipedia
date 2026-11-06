<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yōkaipedia Admin</title>
    <link rel="stylesheet" href="{{ asset('admin.css') }}">
</head>
<body>
<aside class="menu">
    <h2>YŌKAIPEDIA ADMIN</h2>
    <nav>
        <a href="{{ route('admin.yokais.index') }}" class="actif">Yōkais</a>
        <span class="bientot">Pays</span>
        <span class="bientot">Dangers</span>
        <span class="bientot">Utilisateurs</span>
    </nav>
    <div class="compte">
        <p>{{ auth()->user()->nom }}</p>
        <a href="{{ route('yokais.index') }}">← Retour au site</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Déconnexion</button>
        </form>
    </div>
</aside>
<main class="contenu">
    @yield('content')
</main>
</body>
</html>
