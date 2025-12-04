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
<div class="container mt-5">
    <h2>Liste des demandes d'achat</h2>
    <p>Vous pouvez voir ici toutes les demandes d'achat.</p>

    <!-- Exemple de tableau -->
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom du produit</th>
                <th>Coopérative</th>
                <th>Localité</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- Ici tu vas boucler sur tes demandes -->
            {{-- @foreach($demandes as $demande)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $demande->produit }}</td>
                <td>{{ $demande->cooperative->nom }}</td>
                <td>{{ $demande->localite }}</td>
                <td>
                    <!-- Boutons Modifier / Supprimer -->
                </td>
            </tr>
            @endforeach --}}
        </tbody>
    </table>
</div>
@endsection

</body>
</html>