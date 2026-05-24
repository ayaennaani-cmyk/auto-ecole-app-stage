@extends('layouts.dashboard')

@section('content')
<h1>Résultats d'examen</h1>

<a href="{{ route('dashboard.resultat_examens.create') }}">Ajouter un nouveau résultat</a><br><br>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Candidat</th>
        <th>Type</th>
        <th>Résultat</th>
        <th>Date d'examen</th>
        <th>Créé le</th>
    </tr>
    @foreach($resultats as $res)
    <tr>
        <td>{{ $res->id }}</td>
        <td>{{ $res->candidat->nom }}</td>
        <td>{{ $res->type }}</td>
        <td>{{ $res->resultat }}</td>
        <td>{{ $res->date_examen }}</td>
        <td>{{ $res->created_at }}</td>
    </tr>
    @endforeach
</table>
@endsection