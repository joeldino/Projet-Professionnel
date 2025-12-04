<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Culture;

class CultureController extends Controller
{
    // Afficher la page d'accueil avec toutes les cultures
    public function index()
    {
        $cultures = Culture::all(); 
        return view('welcome', compact('cultures'));
    }

    // Afficher le formulaire pour ajouter une culture
    public function create()
    {
        return view('cultures.create');
    }

    // Ajouter une nouvelle culture
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imageName = time() . '_' . $request->image->getClientOriginalName();
        $request->image->move(public_path('images'), $imageName);

        Culture::create([
            'nom' => $request->nom,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        return redirect()->route('home')->with('success', 'Culture ajoutée avec succès !');
    }

    // Afficher le formulaire pour modifier une culture
    public function edit($id)
    {
        $culture = Culture::findOrFail($id);
        return view('cultures.edit', compact('culture'));
    }

    // Mettre à jour une culture
    public function update(Request $request, $id)
    {
        $culture = Culture::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if($request->hasFile('image')){
            $oldImage = public_path('images/' . $culture->image);
            if(file_exists($oldImage)) unlink($oldImage);

            $imageName = time() . '_' . $request->image->getClientOriginalName();
            $request->image->move(public_path('images'), $imageName);
            $culture->image = $imageName;
        }

        $culture->nom = $request->nom;
        $culture->description = $request->description;
        $culture->save();

        return redirect()->route('home')->with('success', 'Culture modifiée avec succès !');
    }

    // Supprimer une culture
    public function destroy($id)
    {
        $culture = Culture::findOrFail($id);

        // Supprimer le fichier image
        $imagePath = public_path('images/' . $culture->image);
        if(file_exists($imagePath)) unlink($imagePath);

        $culture->delete();

        return redirect()->route('home')->with('success', 'Culture supprimée avec succès !');
    }
}
