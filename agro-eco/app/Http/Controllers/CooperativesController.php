<?php

namespace App\Http\Controllers;

use App\Models\Cooperatives;
use Illuminate\Http\Request;
use App\Http\Controllers\CooperativesController;

class CooperativesController extends Controller
{


    public function index()
    {
        $cooperatives = Cooperatives::all();
        return view('welcome', compact('cooperatives'));
    }

    public function create()
    {
        $prefectures = config('togo.prefectures');
        return view('cooperatives.create', compact('prefectures'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'localite' => 'required',
        ]);

        Cooperative::create($request->all());

        return redirect()->route('cooperatives.index')
            ->with('success', 'Coopérative ajoutée avec succès.');
    }

    public function show($id)
    {
        $coop = Cooperative::findOrFail($id);
        return view('cooperatives.show', compact('coop'));
    }

    public function edit($id)
    {
        $coop = Cooperative::findOrFail($id);
        $prefectures = config('togo.prefectures');

        return view('cooperatives.edit', compact('coop', 'prefectures'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required',
            'localite' => 'required'
        ]);

        $coop = Cooperative::findOrFail($id);
        $coop->update($request->all());

        return redirect()->route('cooperatives.index')
            ->with('success', 'Modification réussie.');
    }

    public function destroy($id)
    {
        Cooperative::findOrFail($id)->delete();
        return redirect()->route('cooperatives.index')
            ->with('success', 'Coopérative supprimée.');
    }
}


