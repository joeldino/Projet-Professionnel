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
    <h2>📝 Demande d'achat</h2>

    @if(session('success'))
        <div id="success-alert" class="alert alert-success">
            {{ session('success') }}
        </div>
        <script>
            setTimeout(function() {
                const alert = document.getElementById('success-alert');
                if(alert){
                    alert.style.transition = "opacity 0.5s";
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }
            }, 5000);
        </script>
    @endif

    <!-- Formulaire -->
    <form action="{{ route('demandes.store') }}" method="POST" class="mb-5">
        @csrf
        <div class="row g-3">

    <!-- Coopérative -->
    <div class="col-md-3">
        <label class="form-label">Coopérative</label>
        <select name="cooperative_id" class="form-select" required>
            <option value="">Sélectionnez</option>
            @foreach($cooperatives as $cooperative)
                <option value="{{ $cooperative->id }}">{{ $cooperative->nom }}</option>
            @endforeach
        </select>
    </div>

    <!-- Localité -->
    <div class="col-md-3">
        <label class="form-label">Localité</label>
        <input list="localites_togo" name="localite" class="form-control"
               placeholder="Choisir une localité" required>

        <datalist id="localites_togo">
            <!-- Maritime -->
            <option value="Lomé">
            <option value="Tsévié">
            <option value="Aného">
            <option value="Vogan">
            <option value="Tabligbo">

            <!-- Plateaux -->
            <option value="Atakpamé">
            <option value="Kpalimé">
            <option value="Badou">
            <option value="Amlamé">
            <option value="Notsè">

            <!-- Centrale -->
            <option value="Sokodé">
            <option value="Sotouboua">
            <option value="Blitta">
            <option value="Tchamba">

            <!-- Kara -->
            <option value="Kara">
            <option value="Bafilo">
            <option value="Niamtougou">
            <option value="Pagouda">

            <!-- Savanes -->
            <option value="Dapaong">
            <option value="Mango">
            <option value="Cinkassé">
        </datalist>
    </div>

    <!-- Produit -->
    <div class="col-md-2">
        <label class="form-label">Produit</label>
        <input type="text" name="produit" class="form-control" placeholder="Produit" required>
    </div>

    <!-- Quantité -->
   <div class="col-md-4">
    <label>Quantité</label>
    <div class="input-group">
        <input type="number" name="quantite" class="form-control" placeholder="Quantité" required min="1">
        <span class="input-group-text">kg</span>
    </div>
</div>


    <!-- Message -->
 <div class="col-md-12">
    <textarea name="message" class="form-control" rows="3" placeholder="Message (optionnel)"></textarea>
</div>


</div>

<button type="submit" class="btn btn-success mt-3">Ajouter la demande</button>

    <!-- Historique des demandes -->
    <h3>Historique des demandes</h3>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Coopérative</th>
                <th>Localité</th>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Message</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($demandes as $demande)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $demande->cooperative->nom }}</td>
                    <td>{{ $demande->localite }}</td>
                    <td>{{ $demande->produit }}</td>
                    <td>{{ $demande->quantite }}</td>
                    <td>{{ $demande->message }}</td>
                    <td>{{ $demande->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
 
</body>
</html>