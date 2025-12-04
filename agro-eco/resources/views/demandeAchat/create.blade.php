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
            <h4>Nouvelle Demande d'Achat</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('demandes.store') }}" method="POST">
                @csrf

                <!-- COOPERATIVE -->
                <div class="mb-3">
                    <label class="form-label">Coopérative</label>
                    <select name="cooperative_id" class="form-control" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach($cooperatives as $coop)
                            <option value="{{ $coop->id }}">{{ $coop->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- LOCALITE -->
                <div class="mb-3">
                    <label class="form-label">Localité</label>
                    <select name="localite" class="form-control" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach($localites as $loc)
                            <option value="{{ $loc }}">{{ $loc }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- PRODUIT -->
                <div class="mb-3">
                    <label class="form-label">Produit à acheter</label>
                    <select name="produit" class="form-control" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach($produits as $prod)
                            <option value="{{ $prod }}">{{ $prod }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- BOUTONS -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('demandes.index') }}" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-success">Enregistrer</button>
                </div>

            </form>

        </div>

    </div>
</div>

@endsection

</body>
</html>