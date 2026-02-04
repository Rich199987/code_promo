<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{

    // Spécifiez le nom de la table
    protected $table = 'promocodes';

    protected $fillable = [
        'code',
        'produits_id',
        'discount_percentage',
        'discount_amount',
        'is_featured',
        'max_uses',
        'current_uses',
        'start_date',
        'end_date',
    ];

}
