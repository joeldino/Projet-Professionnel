<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class demandes_achats extends Model
{
    use HasFactory;
    
    protected $table = 'demandes_achats';
    protected $fillable = [
        'cooperative_id',
        'localite',
        'produit',
        'quantite',
        'message'
    ];

    protected $casts = [
        'articles' => 'array',
    ];

    public function cooperative()
    {
        return $this->belongsTo(Cooperative::class);
    }
}

