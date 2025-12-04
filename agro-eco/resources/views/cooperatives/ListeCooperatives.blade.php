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
<h3>{{ $coop->nom }} ({{ $coop->localite }})</h3>

<p><strong>Description :</strong> {{ $coop->description }}</p>

<hr>

<div class="row">

    <div class="col-md-4">
        <h5>Comité de Gestion</h5>
        <a href="{{ route('gestion.index', $coop->id) }}" class="btn btn-success btn-sm">Ouvrir</a>
    </div>

    <div class="col-md-4">
        <h5>Comité de Suivi</h5>
        <a href="{{ route('suivi.index', $coop->id) }}" class="btn btn-success btn-sm">Ouvrir</a>
    </div>

    <div class="col-md-4">
        <h5>Membres</h5>
        <a href="{{ route('membres.index', $coop->id) }}" class="btn btn-success btn-sm">Ouvrir</a>
    </div>

</div>

@endsection

</body>
</html>