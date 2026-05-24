<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ResultatExamen;
use App\Models\Candidat;

class ResultatExamenController extends Controller
{
    public function index()
    {
        $resultats = ResultatExamen::with('candidat')->orderBy('date_examen', 'desc')->get();
        return view('dashboard.resultat_examens.index', compact('resultats'));
    }

    public function create()
    {
        $candidats = Candidat::all();
        return view('dashboard.resultat_examens.create', compact('candidats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'candidat_id' => 'required|exists:candidats,id',
            'type' => 'required|string',
            'resultat' => 'required|string',
            'date_examen' => 'required|date',
        ]);

        ResultatExamen::create($request->all());

        return redirect()->route('dashboard.resultat_examens.index')->with('success', 'Résultat enregistré avec succès.');
    }
}