<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = [
        "nom",
        "description",
        "prix"
    ];

    
    public function commandes() {
        return $this->belongsToMany(Commande::class);
    }
}
