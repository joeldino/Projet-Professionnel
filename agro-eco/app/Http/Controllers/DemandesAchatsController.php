<?php

namespace App\Http\Controllers;

use App\Models\Cooperatives;
use Illuminate\Http\Request;
use App\Models\demandes_achats;
use App\Http\Controllers\DemandesAchatsController;

class DemandesAchatsController extends Controller
{
    // Liste des demandes et formulaire
    public function index()
    {
        $cooperatives = Cooperatives::all(); // Pour le select
        $demandes = demandes_achats::all(); // Historique
        return view('demandeAchat.index', compact('cooperatives', 'demandes'));
    }

    // Enregistrer une nouvelle demande
    public function store(Request $request)
    {
            $request->validate([
            'cooperative_id' => 'required',
            'localite' => 'required',
            'produit' => 'required',
            'quantite' => 'required|integer|min:1',
            'message' => 'nullable|string',
        ]);

           DemandesAchats::create([
            'cooperative_id' => $request->cooperative_id,
            'localite' => $request->localite,
            'produit' => $request->produit,
            'quantite' => $request->quantite,
            'message' => $request->message,
        ]);

        return redirect()->route('demandes.index')->with('success', 'Demande ajoutée avec succès !');
    }
}
