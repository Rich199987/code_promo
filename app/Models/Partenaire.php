<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partenaire extends Model
{
    // Définir les colonnes qui peuvent être remplies via des formulaires
    protected $fillable = [
        
        'business_name',
        'contact_name',
        'email',
        'phone',
        'address',
        'website',
    ];

    // Relation avec le modèle Promotion
    public function promotions()
    {
        return $this->hasMany(Promotion::class, 'partenaires_id');
    }
}
