<?php

namespace App\Http\Controllers;
use App\Models\Cooperative;
use App\Models\comite_gestions;
use Illuminate\Http\Request;

class ComiteGestionsController extends Controller
{



    public function index($cooperative_id)
    {
        $coop = Cooperative::findOrFail($cooperative_id);
        $gestion = $coop->gestion;

        return view('gestion.index', compact('coop', 'gestion'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cooperative_id' => 'required',
            'nom' => 'required',
            'poste' => 'required',
        ]);

        ComiteGestion::create($request->all());

        return back()->with('success', 'Membre du comité de gestion ajouté.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required',
            'poste' => 'required',
        ]);

        $gestion = ComiteGestion::findOrFail($id);
        $gestion->update($request->all());

        return back()->with('success', 'Modification réussie.');
    }

    public function destroy($id)
    {
        ComiteGestion::findOrFail($id)->delete();
        return back()->with('success', 'Supprimé.');
    }
}


