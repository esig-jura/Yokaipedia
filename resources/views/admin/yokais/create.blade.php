@extends('admin.layout')

@section('content')
    <div class="entete">
        <h1>Ajouter un yōkai</h1>
    </div>

    <form method="POST" action="{{ route('admin.yokais.store') }}" class="formulaire" enctype="multipart/form-data">
        @csrf
        @include('admin.yokais._form', ['bouton' => 'Enregistrer'])
    </form>
@endsection
