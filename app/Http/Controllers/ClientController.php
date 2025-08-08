<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $clients = Client::when($search, function ($query, $search) {
            $query->where('nom', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        })->orderBy("created_at", "desc")->paginate(3);

        return view('clients.index', compact('clients', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("clients.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "nom" => "string|max:255|required",
            "email" => "string|max:255|required",
            "telephone" => "string|max:255|required",
            "adresse" => "string|max:500|required"
        ]);

        Client::create($request->only(["nom", "email", "telephone", "adresse"]));

        return redirect()->route("clients.index")->with("success","Client ajouté avec succès !");
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        return view("clients.show", compact("client"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        return view("clients.edit", compact("client"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            "nom" => "string|max:255|required",
            "email" => "string|max:255|required",
            "telephone" => "string|max:255|required",
            "adresse" => "string|max:500|required"
        ]);

        $client->update($validated);

        return redirect()->route("clients.index")->with("success","Client modifié avec succès !");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route("clients.index")->with("success","Client supprimé avec succès !");
    }
}