<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    protected $table = 'promotions';

    protected $fillable = [
        'title',
        'description',
        'partenaires_id',
        'price',
        'original_price',
        'start_date',
        'end_date',
    ];

    // Relation avec le modèle Partenaire
    public function partenaire()
    {
        return $this->belongsTo(Partenaire::class, 'partenaires_id');
    }
}