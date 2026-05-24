@extends('layouts.dashboard')

@section('content')
<h1>Ajouter un résultat d'examen</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form action="{{ route('dashboard.resultat_examens.store') }}" method="POST">
    @csrf
    <label for="candidat_id">Candidat :</label>
    <select name="candidat_id" required>
        @foreach($candidats as $candidat)
            <option value="{{ $candidat->id }}">{{ $candidat->nom }}</option>
        @endforeach
    </select><br><br>

    <label for="type">Type d'examen :</label>
    <input type="text" name="type" required><br><br>

    <label for="resultat">Résultat :</label>
    <select name="resultat" required>
        <option value="Admis">Admis</option>
        <option value="Non Admis">Non Admis</option>
    </select><br><br>

    <label for="date_examen">Date de l'examen :</label>
    <input type="date" name="date_examen" required><br><br>

    <button type="submit">Enregistrer</button>
</form>

<a href="{{ route('dashboard.resultat_examens.index') }}">Retour à la liste</a>
@endsection