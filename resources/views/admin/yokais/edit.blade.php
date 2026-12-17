@extends('admin.layout')

@section('content')
    <div class="entete">
        <h1>Modifier un yōkai</h1>
    </div>

    @if($wikipedia)
        <aside class="apercu">
            <img src="{{ $wikipedia['miniature'] ?: asset('images/yokai-defaut.svg') }}"
                 alt="{{ $wikipedia['titre'] }}">
            <p>
                <strong>{{ $wikipedia['titre'] }}</strong><br>
                {{ $wikipedia['description'] }}<br>
                <a href="{{ $wikipedia['url'] }}" target="_blank" rel="noopener">Voir l'article sur Wikipédia</a>
                <small>(Wikipédia, CC BY-SA)</small>
            </p>
        </aside>
    @else
        <p class="apercu-vide">Aucun aperçu Wikipédia (titre vide, introuvable, ou service indisponible).</p>
    @endif

    <form method="POST" action="{{ route('admin.yokais.update', $yokai) }}" class="formulaire" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.yokais._form', ['bouton' => 'Enregistrer les modifications'])
    </form>
@endsection
