@extends('layouts.app')

@section('content')

<div class="text-center mt-5">
    <h2>🌾 Bienvenue dans la plateforme Agricole</h2>
    <p>Gérez vos coopératives, demandes d'achat et comités facilement.</p>
</div>

<!-- Formulaire pour ajouter une culture -->
<div class="container mt-5">
    <h3>Ajouter une nouvelle culture</h3>

    <!-- Alerte succès -->
    @if(session('success'))
        <div id="success-alert" class="alert alert-success">
            {{ session('success') }}
        </div>

        <script>
            // Masquer l'alerte après 5 secondes
            setTimeout(function() {
                const alert = document.getElementById('success-alert');
                if(alert){
                    alert.style.transition = "opacity 0.5s";
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500); // supprime l'élément du DOM
                }
            }, 5000);
        </script>
    @endif

    <form action="{{ route('cultures.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-4 mb-3">
                <input type="text" class="form-control" name="nom" placeholder="Nom de la culture" required>
            </div>
            <div class="col-md-4 mb-3">
                <input type="file" class="form-control" name="image" required>
            </div>
            <div class="col-md-4 mb-3">
                <textarea class="form-control" name="description" placeholder="Description (optionnel)"></textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-success">Ajouter</button>
    </form>
</div>

<!-- Liste des cultures -->
<div class="row mt-5">
    @foreach($cultures as $culture)
        <div class="col-md-3 mb-3">
            <div class="card shadow culture-card">
                <img src="{{ asset('images/' . $culture->image) }}" class="card-img-top" alt="{{ $culture->nom }}">
                <div class="card-body text-center">
                    <p><strong>{{ $culture->nom }}</strong></p>
                    <small>{{ $culture->description }}</small>

                    <!-- Boutons Modifier et Supprimer -->
                    <div class="mt-2">
                        <a href="{{ route('cultures.edit', $culture->id) }}" class="btn btn-primary btn-sm">Modifier</a>
                        
                        <form action="{{ route('cultures.destroy', $culture->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Voulez-vous vraiment supprimer cette culture ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

@endsection

@section('styles')
<style>
.culture-card {
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
}
.culture-card:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
}
</style>
@endsection
