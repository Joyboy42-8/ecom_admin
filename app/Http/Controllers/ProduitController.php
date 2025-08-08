<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $produits = Produit::when($search, function ($query, $search) {
            $query->where('nom', 'like', "%{$search}%");
        })->orderBy("created_at", "desc")->paginate(3);    

        return view('produits.index', compact('produits', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("produits.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "nom" => "string|max:255|required",
            "description" => "string|max:1000|required",
            "prix" => "max:255|required"
        ]);

        Produit::create($request->only(["nom", "description", "prix"]));

        return redirect()->route("produits.index")->with("success", "Produit ajoutée avec succès !");
    }

    /**
     * Display the specified resource.
     */
    public function show(Produit $produit)
    {
        return view("produits.show", compact("produit"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produit $produit)
    {
        return view("produits.edit", compact("produit"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produit $produit)
    {
        $validated = $request->validate([
            "nom" => "string|max:255|required",
            "description" => "string|max:1000|required",
            "prix" => "decimal:2,8|max:255|required"
        ]);

        $produit->update($validated);

        return redirect()->route("produits.index")->with("success", "Produit modifiée avec succès !");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produit $produit)
    {
        $produit->delete();

        return redirect()->route("produits.index")->with("success", "Produit supprimée avec succès !");
    }
}
