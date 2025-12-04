<?php

namespace App\Http\Controllers;

use App\Models\comite_suivis;
use Illuminate\Http\Request;
namespace App\Http\Controllers;
use App\Models\Cooperative;


class ComiteSuiviController extends Controller
{
    public function index($cooperative_id)
    {
        $coop = Cooperative::findOrFail($cooperative_id);
        $suivi = $coop->suivi;

        return view('suivi.index', compact('coop', 'suivi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cooperative_id' => 'required',
            'nom' => 'required',
            'role' => 'required',
        ]);

        ComiteSuivi::create($request->all());

        return back()->with('success', 'Membre du comité de suivi ajouté.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required',
            'role' => 'required',
        ]);

        $suivi = ComiteSuivi::findOrFail($id);
        $suivi->update($request->all());

        return back()->with('success', 'Modification réussie.');
    }

    public function destroy($id)
    {
        ComiteSuivi::findOrFail($id)->delete();
        return back()->with('success', 'Supprimé.');
    }
}

