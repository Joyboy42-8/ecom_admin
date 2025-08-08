<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Client;
use App\Models\Produit;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $commandes = Commande::with("client")->latest()->paginate(3);
        return view("commandes.index", compact("commandes"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::all();
        $produits = Produit::all();
        return view("commandes.create", compact("clients", "produits"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "client_id" => "required|exists:clients,id",
            "produits" => "required|array",
            "produits.*" => "exists:produits,id"
        ]);

        Commande::create([
            "client_id" => $request->client_id,
            "produits" => $request->produits,
        ]);

        return redirect()->route("commandes.index")->with("success","Commande crée avec succès !");
    }

    /**
     * Display the specified resource.
     */
    public function show(Commande $commande)
    {
        $client = $commande->client;
        $produits = Produit::whereIn("id", $commande->produits)->get();
        return view("commandes.show", compact("commande", "client", "produits"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Commande $commande)
    {
        $clients = Client::all();
        $produits = Produit::all();
        return view("commandes.edit", compact("commande", "clients", "produits"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Commande $commande)
    {
        $request->validate([
            "client_id" => "required|exists:clients,id",
            "produits" => "required|array",
            "produits.*" => "exists:produits,id"
        ]);

        $commande->update([
            "client_id" => $request->client_id,
            "produits" => $request->produits
        ]);

        return redirect()->route("commandes.index")->with("success","Commande modifiée avec succès !");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Commande $commande)
    {
        $commande->delete();

        return redirect()->route("commandes.index")->with("success","Commande supprimée avec succès !");
    }
}
