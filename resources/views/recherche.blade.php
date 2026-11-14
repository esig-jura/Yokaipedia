@extends('base')

@section('content')
    <link rel="stylesheet" href="{{ asset('recherche.css') }}">

    <h1>Recherche</h1>
    <hr>

    @if($errors->any())
        <p class="erreur">Recherche invalide : vérifie les valeurs choisies.</p>
    @endif

    <form method="GET" action="{{ route('recherche') }}" class="filtres">
        <p class="ligne-recherche">
            <input type="search" name="q" value="{{ $filtres['q'] ?? '' }}"
                   placeholder="Rechercher une créature…" maxlength="100">
            <button type="submit">Rechercher</button>
        </p>

        <p class="ligne-filtres">
            <label>Pays
                <select name="pays">
                    <option value="">Tous</option>
                    @foreach($listePays as $p)
                        <option value="{{ $p->id }}" @selected(($filtres['pays'] ?? '') == $p->id)>{{ $p->nom }}</option>
                    @endforeach
                </select>
            </label>

            <label>Danger
                <select name="danger">
                    <option value="">Tous</option>
                    @foreach($dangers as $d)
                        <option value="{{ $d->id }}" @selected(($filtres['danger'] ?? '') == $d->id)>{{ $d->niveau }}</option>
                    @endforeach
                </select>
            </label>

            <label>Trier par
                <select name="tri">
                    @foreach(['nom_asc' => 'Nom (A-Z)', 'nom_desc' => 'Nom (Z-A)', 'danger_asc' => 'Danger (croissant)', 'danger_desc' => 'Danger (décroissant)'] as $valeur => $libelle)
                        <option value="{{ $valeur }}" @selected(($filtres['tri'] ?? 'nom_asc') === $valeur)>{{ $libelle }}</option>
                    @endforeach
                </select>
            </label>
        </p>

        <p><a href="{{ route('recherche') }}" class="reinit">Réinitialiser</a></p>
    </form>

    <p class="compteur">Résultats ({{ $yokais->total() }})</p>

    <ul class="resultats">
        @forelse($yokais as $yokai)
            <li>
                <a href="{{ route('yokais.show', ['id' => $yokai->id]) }}" class="carte">
                    <img src="{{ $yokai->image_url ?: asset('images/yokai-defaut.svg') }}" alt="{{ $yokai->nom }}">
                    <span class="texte">
                        <strong>{{ $yokai->nom }}</strong>
                        <em>{{ $yokai->pays?->nom }} · {{ $yokai->danger?->niveau }}</em>
                        <span>{{ \Illuminate\Support\Str::limit($yokai->description, 90) }}</span>
                    </span>
                    <span class="fleche">›</span>
                </a>
            </li>
        @empty
            <li class="vide">Aucun résultat.</li>
        @endforelse
    </ul>

    {{ $yokais->links('pagination::bootstrap-4') }}
@endsection
