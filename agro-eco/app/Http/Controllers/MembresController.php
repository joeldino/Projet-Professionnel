<?php

namespace App\Http\Controllers;

use App\Models\membres;
use Illuminate\Http\Request;

namespace App\Http\Controllers;
use App\Models\Cooperative;

class MembreController extends Controller
{
    public function index($cooperative_id)
    {
        $coop = Cooperative::findOrFail($cooperative_id);
        $membres = $coop->membres;

        return view('membres.index', compact('coop', 'membres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cooperative_id' => 'required',
            'nom' => 'required',
            'prenom' => 'required',
        ]);

        Membre::create($request->all());

        return back()->with('success', 'Membre ajouté.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
        ]);

        $membre = Membre::findOrFail($id);
        $membre->update($request->all());

        return back()->with('success', 'Modification réussie.');
    }

    public function destroy($id)
    {
        Membre::findOrFail($id)->delete();
        return back()->with('success', 'Supprimé.');
    }
}
