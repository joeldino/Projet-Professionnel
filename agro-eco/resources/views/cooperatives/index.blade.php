<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Liste des Coopératives</h3>
    <a href="{{ route('cooperatives.create') }}" class="btn btn-success">Ajouter une Coopérative</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-success">
        <tr>
            <th>Nom</th>
            <th>Localité</th>
            <th>Date de création</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($cooperatives as $c)
        <tr>
            <td>{{ $c->nom }}</td>
            <td>{{ $c->localite }}</td>
            <td>{{ $c->date_creation }}</td>
            <td>
                <a href="{{ route('cooperatives.show', $c->id) }}" class="btn btn-info btn-sm">Voir</a>
                <a href="{{ route('cooperatives.edit', $c->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                <form action="{{ route('cooperatives.destroy', $c->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>

</table>

@endsection

@extends('layouts.app')

@section('content')

<h3>Ajouter une Coopérative</h3>

<form action="{{ route('cooperatives.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nom de la coopérative</label>
        <input type="text" class="form-control" name="nom" required>
    </div>

    <div class="mb-3">
        <label>Localité</label>
        <select name="localite" class="form-control" required>
            <option value="">Sélectionner...</option>
            @foreach($prefectures as $p)
            <option value="{{ $p }}">{{ $p }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Date de création</label>
        <input type="date" class="form-control" name="date_creation">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Enregistrer</button>
</form>

@endsection

</body>
</html>
