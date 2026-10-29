<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yōkaipedia</title>
    <link rel="stylesheet" href="{{ asset('yokai.css') }}">
</head>
<body>
<nav>
    <ul>
        <li><a href="{{ route('yokais.index') }}">Bestiaire</a></li>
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
