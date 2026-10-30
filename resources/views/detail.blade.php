@extends('base')

@section('content')
    <h1>{{ $yokai->nom }}</h1>
    <hr>
    @if($yokai->image_url)
        <img src="{{ $yokai->image_url }}" alt="{{ $yokai->nom }}" width="300">
    @endif
    <table>
        <tr>
            <td>Description</td>
            <td>{{ $yokai->description }}</td>
        </tr>
        <tr>
            <td>Faiblesse</td>
            <td>{{ $yokai->faiblesse ?? 'Inconnue' }}</td>
        </tr>
        <tr>
            <td>Pays</td>
            <td>{{ $yokai->pays->nom }}</td>
        </tr>
        <tr>
            <td>Danger</td>
            <td>{{ $yokai->danger->niveau }}</td>
        </tr>
    </table>
    <p><a href="{{ route('yokais.index') }}">← Retour à la liste</a></p>
@endsection
