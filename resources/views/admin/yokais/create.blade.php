@extends('admin.layout')

@section('content')
    <div class="entete">
        <h1>Ajouter un yōkai</h1>
    </div>

    <form method="POST" action="{{ route('admin.yokais.store') }}" class="formulaire">
        @csrf

        <p>
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required>
            @error('nom') <strong class="erreur">{{ $message }}</strong> @enderror
        </p>

        <p>
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
            @error('description') <strong class="erreur">{{ $message }}</strong> @enderror
        </p>

        <p>
            <label for="faiblesse">Faiblesse (facultatif)</label>
            <textarea id="faiblesse" name="faiblesse" rows="3">{{ old('faiblesse') }}</textarea>
            @error('faiblesse') <strong class="erreur">{{ $message }}</strong> @enderror
        </p>

        <p>
            <label for="pays_id">Pays</label>
            <select id="pays_id" name="pays_id" required>
                <option value="">— Choisir —</option>
                @foreach($listePays as $p)
                    <option value="{{ $p->id }}" @selected(old('pays_id') == $p->id)>{{ $p->nom }}</option>
                @endforeach
            </select>
            @error('pays_id') <strong class="erreur">{{ $message }}</strong> @enderror
        </p>

        <p>
            <label for="danger_id">Danger</label>
            <select id="danger_id" name="danger_id" required>
                <option value="">— Choisir —</option>
                @foreach($dangers as $d)
                    <option value="{{ $d->id }}" @selected(old('danger_id') == $d->id)>{{ $d->niveau }}</option>
                @endforeach
            </select>
            @error('danger_id') <strong class="erreur">{{ $message }}</strong> @enderror
        </p>

        <button type="submit">Enregistrer</button>
        <a href="{{ route('admin.yokais.index') }}">Annuler</a>
    </form>
@endsection
