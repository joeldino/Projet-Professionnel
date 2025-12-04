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

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Modifier un membre du Comité de Gestion</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('comite_gestion.update', $comite->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" value="{{ $comite->nom }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fonction</label>
                    <input type="text" name="fonction" class="form-control" value="{{ $comite->fonction }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="telephone" class="form-control" value="{{ $comite->telephone }}" required>
                </div>

                <div class="d-flex justify-content-between">
                    
                    <!-- BOUTON ANNULER -->
                    <a href="{{ route('comite_gestion.index') }}" class="btn btn-secondary">
                        Annuler
                    </a>

                    <button type="submit" class="btn btn-success">
                        Enregistrer
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection

</body>
</html>