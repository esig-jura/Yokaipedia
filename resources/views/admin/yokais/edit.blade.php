@extends('admin.layout')

@section('content')
    <div class="entete">
        <h1>Modifier un yōkai</h1>
    </div>

    <form method="POST" action="{{ route('admin.yokais.update', $yokai) }}" class="formulaire">
        @csrf
        @method('PUT')
        @include('admin.yokais._form', ['bouton' => 'Enregistrer les modifications'])
    </form>
@endsection
