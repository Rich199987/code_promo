<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Actualite extends Model
{
    // Nom explicite de la table (si nécessaire)
    protected $table = 'actualites';

    // Colonnes qui peuvent être remplies via des formulaires ou des méthodes comme create()

    protected $fillable = [
        'title',
        'content',
        'image',
        'published_date',
    ];
}
