<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Objet;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::orderBy('nom')->get();
        $compteurs = Objet::selectRaw('id_categorie, COUNT(*) as nb')
            ->groupBy('id_categorie')->pluck('nb', 'id_categorie');

        return view('admin.categories.index', compact('categories', 'compteurs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'         => 'required|string|max:100|unique:categorie,nom',
            'description' => 'nullable|string|max:500',
        ]);

        Categorie::create($data);

        return back()->with('succes', 'Catégorie ajoutée.');
    }

    public function update(Request $request, $id)
    {
        $categorie = Categorie::findOrFail($id);

        $data = $request->validate([
            'nom'         => 'required|string|max:100|unique:categorie,nom,' . $id . ',id_categorie',
            'description' => 'nullable|string|max:500',
        ]);

        $categorie->update($data);

        return back()->with('succes', 'Catégorie modifiée.');
    }

    public function destroy($id)
    {
        $categorie = Categorie::findOrFail($id);

        if (Objet::where('id_categorie', $id)->exists()) {
            return back()->withErrors(['categorie' => 'Impossible de supprimer : des objets utilisent cette catégorie.']);
        }

        $categorie->delete();

        return back()->with('succes', 'Catégorie supprimée.');
    }
}