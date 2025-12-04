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

    <h3>Historique des Demandes d'Achat</h3>

    <div class="card shadow mt-3">
        <div class="card-body">

            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Coopérative</th>
                        <th>Localité</th>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($historique as $d)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $d->cooperative->nom }}</td>
                            <td>{{ $d->localite }}</td>
                            <td>{{ $d->produit }}</td>
                            <td>{{ $d->quantite }}</td>
                            <td>{{ $d->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection

</body>
</html>