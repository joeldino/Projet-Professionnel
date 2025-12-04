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
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>Comité de Suivi</h3>

        <a href="{{ route('comite_suivi.create') }}" class="btn btn-primary">
            + Ajouter un membre
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Fonction</th>
                        <th>Téléphone</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($comites as $comite)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $comite->nom }}</td>
                            <td>{{ $comite->fonction }}</td>
                            <td>{{ $comite->telephone }}</td>

                            <td class="d-flex justify-content-center gap-2">

                                <!-- Bouton Modifier -->
                                <a href="{{ route('comite_suivi.edit', $comite->id) }}" 
                                   class="btn btn-warning btn-sm">
                                    Modifier
                                </a>

                                <!-- Bouton Supprimer -->
                                <form action="{{ route('comite_suivi.destroy', $comite->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Supprimer ce membre ?');">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">
                                        Supprimer
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-muted">Aucun membre trouvé</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Ajouter un membre du Comité de Suivi</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('comite_suivi.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fonction</label>
                    <input type="text" name="fonction" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="telephone" class="form-control" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('comite_suivi.index') }}" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-success">Ajouter</button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection


</body>
</html>