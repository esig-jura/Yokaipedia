<p>
    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" value="{{ old('nom', $yokai->nom ?? '') }}" required>
    @error('nom') <strong class="erreur">{{ $message }}</strong> @enderror
</p>

<p>
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" required>{{ old('description', $yokai->description ?? '') }}</textarea>
    @error('description') <strong class="erreur">{{ $message }}</strong> @enderror
</p>

<p>
    <label for="faiblesse">Faiblesse (facultatif)</label>
    <textarea id="faiblesse" name="faiblesse" rows="3">{{ old('faiblesse', $yokai->faiblesse ?? '') }}</textarea>
    @error('faiblesse') <strong class="erreur">{{ $message }}</strong> @enderror
</p>
<p>
    <label for="image">Image (facultatif)</label>
    @if($yokai->image_url ?? null)
        <img src="{{ $yokai->image_url }}" alt="{{ $yokai->nom }}" width="120"><br>
    @endif
    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
    <small>JPG, PNG ou WebP, 2 Mo max. Laisse vide pour garder l'image actuelle.</small>
    @error('image') <strong class="erreur">{{ $message }}</strong> @enderror
</p>
<p>
    <label for="wikipedia_titre">Titre de l'article Wikipédia (facultatif)</label>
    <input type="text" id="wikipedia_titre" name="wikipedia_titre"
           value="{{ old('wikipedia_titre', $yokai->wikipedia_titre ?? '') }}" maxlength="255">
    <small>Titre exact sur fr.wikipedia.org, tel qu'il apparaît dans l'adresse (par exemple Kappa_(mythologie)).</small>
    @error('wikipedia_titre') <strong class="erreur">{{ $message }}</strong> @enderror
</p>

<p>
    <label for="pays_id">Pays</label>
    <select id="pays_id" name="pays_id" required>
        <option value="">— Choisir —</option>
        @foreach($listePays as $p)
            <option value="{{ $p->id }}" @selected(old('pays_id', $yokai->pays_id ?? '') == $p->id)>{{ $p->nom }}</option>
        @endforeach
    </select>
    @error('pays_id') <strong class="erreur">{{ $message }}</strong> @enderror
</p>

<p>
    <label for="danger_id">Danger</label>
    <select id="danger_id" name="danger_id" required>
        <option value="">— Choisir —</option>
        @foreach($dangers as $d)
            <option value="{{ $d->id }}" @selected(old('danger_id', $yokai->danger_id ?? '') == $d->id)>{{ $d->niveau }}</option>
        @endforeach
    </select>
    @error('danger_id') <strong class="erreur">{{ $message }}</strong> @enderror
</p>

<button type="submit">{{ $bouton }}</button>
<a href="{{ route('admin.yokais.index') }}">Annuler</a>
