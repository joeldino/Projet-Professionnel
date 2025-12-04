<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cooperatives extends Model
{
    use HasFactory;
    

    protected $fillable = [
        'nom', 'localite', 'description', 'date_creation'
    ];

    public function gestion()
    {
        return $this->hasMany(ComiteGestion::class);
    }

    public function suivi()
    {
        return $this->hasMany(ComiteSuivi::class);
    }

    public function membres()
    {
        return $this->hasMany(Membre::class);
    }

    public function demandes()
    {
        return $this->hasMany(DemandeAchat::class);
    }
}


