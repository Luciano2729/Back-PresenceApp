<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;

class CategorieController extends Controller
{
    public function index()
    {
        // return Categorie::all();

        $categories = Categorie::paginate(10);
        return response()->json($categories);

    }

    public function getCats()
    {
        $cats = Categorie::All();
        return response()->json($cats);

    }

    public function store(Request $request)
    {
        $request->validate([
            'numeroCompte' => 'required',
            'titre' => 'required|string',
        ]);

        return Categorie::create($request->all());
    }

    public function show($id)
    {
        return Categorie::finOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'numeroCompte' => 'required',
            'titre' => 'required',
        ]);

        $categorie = Categorie::findOrFail($id);
        $categorie->update($request->all());

        // return $categorie;
    }

    public function destroy($id)
    {
        $category = Categorie::findOrFail($id);
        $category->delete();

    }

}
