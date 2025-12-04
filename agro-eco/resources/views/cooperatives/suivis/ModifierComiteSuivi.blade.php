<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form action="{{ route('comiteSuivi.update', $membre->id) }}" method="POST" class="mt-3">
@csrf
@method('PUT')


<div class="mb-3">
<label>Nom</label>
<input type="text" class="form-control" name="nom" value="{{ $membre->nom }}" required>
</div>


<div class="mb-3">
<label>Poste</label>
<input type="text" class="form-control" name="poste" value="{{ $membre->poste }}" required>
</div>


<button class="btn btn-success">Mettre à jour</button>
<a href="javascript:history.back()" class="btn btn-secondary">Annuler</a>
</form>

@extends('layouts.app')
@section('content')
<div class="container mt-4">
<h3>Modifier un membre du comité de suivi</h3>
</body>
</html>