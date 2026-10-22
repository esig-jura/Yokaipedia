@extends('yokai.base')

@section('content')
    <h1>Bestiaire</h1>
    <hr>
    @forelse($yokais as $yokai)
        <div>
            <p>
                {{ $yokai->nom }}
                <a href="{{ route('yokais.show', ['id' => $yokai->id]) }}">détail</a>
            </p>
        </div>
    @empty
        <p>Aucun yōkai pour le moment.</p>
    @endforelse
@endsection
