<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CommandeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name("home");

Route::resource("clients", ClientController::class)->parameters(["clients" => "client"]);
Route::resource("produits", ProduitController::class)->parameters(["produits" => "produit"]);
Route::resource("commandes", CommandeController::class)->parameters(["commandes" => "commande"]);