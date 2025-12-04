<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class comite_gestions extends Model
{
    use HasFactory;
    

    protected $fillable = ['cooperative_id', 'nom', 'poste', 'telephone'];

    public function cooperative()
    {
        return $this->belongsTo(Cooperative::class);
    }
}


