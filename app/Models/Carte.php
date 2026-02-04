<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carte extends Model
{
    // Nom explicite de la table (si nécessaire)
    protected $table = 'cartes';

    // Colonnes qui peuvent être remplies via des formulaires ou des méthodes comme create()


    protected $fillable = [
        'card_number',
        'first_name',
        'last_name',
        'birth_date',
        'email',
        'phone',
        'address',
        'is_active',
        'expiry_date',
    ];
   
}
