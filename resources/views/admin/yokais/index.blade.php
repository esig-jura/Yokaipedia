@extends('admin.layout')

@section('content')
    <div class="entete">
        <h1>Gestion des yōkais</h1>
        <a href="{{ route('admin.yokais.create') }}" class="bouton">+ Ajouter un yōkai</a>
            @if(session('succes'))
                <p class="succes">{{ session('succes') }}</p>
            @endif
    </div>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Pays</th>
            <th>Danger</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse($yokais as $yokai)
            <tr>
                <td>{{ $yokai->id }}</td>
                <td>{{ $yokai->nom }}</td>
                <td>{{ $yokai->pays?->nom ?? '—' }}</td>
                <td>{{ $yokai->danger?->niveau ?? '—' }}</td>
                <td>
                    <a href="{{ route('admin.yokais.edit', $yokai) }}" class="lien-action">Modifier</a>
                    <form method="POST" action="{{ route('admin.yokais.destroy', $yokai) }}"
                          class="form-supprimer"
                          onsubmit="return confirm('Supprimer ce yōkai ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Aucun yōkai.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $yokais->links('pagination::bootstrap-4') }}
@endsection
