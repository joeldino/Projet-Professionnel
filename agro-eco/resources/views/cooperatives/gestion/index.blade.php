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
        <h3>Comité de Gestion</h3>

        <a href="{{ route('comite_gestion.create') }}" class="btn btn-primary">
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
                                <a href="{{ route('comite_gestion.edit', $comite->id) }}" 
                                   class="btn btn-warning btn-sm">
                                    Modifier
                                </a>

                                <!-- Bouton Supprimer -->
                                <form action="{{ route('comite_gestion.destroy', $comite->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Voulez-vous vraiment supprimer ?');">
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
                            <td colspan="5" class="text-muted">Aucun membre disponible</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection

</body>
</html>