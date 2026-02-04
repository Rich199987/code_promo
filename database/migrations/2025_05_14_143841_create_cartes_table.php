<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    { Schema::create('cartes', function (Blueprint $table) {
        $table->id();
        $table->string('card_number')->unique(); // Numéro unique de la carte
        $table->string('first_name'); // Prénom de l'utilisateur
        $table->string('last_name'); // Nom de l'utilisateur
        $table->date('birth_date')->nullable(); // Rendre la date de naissance facultative
        $table->string('email')->unique(); // Email de l'utilisateur
        $table->string('phone')->nullable(); // Numéro de téléphone
        $table->string('address')->nullable(); // Adresse de l'utilisateur
        $table->boolean('is_active')->default(true); // Statut actif/inactif
        $table->date('expiry_date'); // Date d'expiration de la carte
        $table->timestamps(); // Champs created_at et updated_at
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cartes');
    }
};
