<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
     protected $fillable = [
        'matricule','nom_prenom','lieu_nais','nationalite','pack_sms','date_nais',
        'email','telephone','adresse','genre'
    ];

}
