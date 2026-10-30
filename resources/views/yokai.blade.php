@extends('base')

@section('content')
    <h1>ようかい</h1>
    <hr>
    @forelse($yokais as $yokai)
        <div>
            <p>
                {{ $yokai->nom }}
                <span>{{ $yokai->pays->nom }} · {{ $yokai->danger->niveau }}</span>
                <a href="{{ route('yokais.show', ['id' => $yokai->id]) }}">détail</a>
            </p>
        </div>
    @empty
        <p>Aucun yōkai pour le moment.</p>
    @endforelse
@endsection
