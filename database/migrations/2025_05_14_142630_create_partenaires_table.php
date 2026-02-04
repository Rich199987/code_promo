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
    {
        Schema::create('partenaires', function (Blueprint $table) {
            $table->id();
            $table->string('business_name'); // Nom de l'entreprise
            $table->string('contact_name'); // Nom du contact
            $table->string('email')->unique(); // Email du partenaire
            $table->string('phone')->nullable(); // Numéro de téléphone
            $table->string('address')->nullable(); // Adresse
            $table->string('website')->nullable(); // Site web
            $table->timestamps(); // Champs created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partenaires');
    }
};
