@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Modifier la culture</h2>

    <form action="{{ route('cultures.update', $culture->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" name="nom" value="{{ $culture->nom }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" name="description">{{ $culture->description }}</textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image (laisser vide pour ne pas changer)</label>
            <input type="file" class="form-control" name="image">
            <img src="{{ asset('images/' . $culture->image) }}" alt="{{ $culture->nom }}" class="mt-2" width="150">
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('home') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
