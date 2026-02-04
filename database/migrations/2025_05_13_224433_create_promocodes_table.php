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
        Schema::create('promocodes', function (Blueprint $table) {
            $table->id();
$table->string('code')->unique(); // Code promo unique
            $table->integer('discount_percentage')->nullable(); // Pourcentage de réduction
            $table->decimal('discount_amount', 8, 2)->nullable(); // Montant de réduction
            $table->string('profile')->nullable(); // Profil ciblé (étudiant, professionnel, etc.)
            $table->string('location')->nullable(); // Localisation
            $table->date('start_date'); // Date de début de validité
            $table->date('end_date'); // Date de fin de validité
            $table->integer('max_uses')->nullable(); // Nombre maximum d'utilisations
            $table->integer('current_uses')->default(0); // Nombre actuel d'utilisations
            $table->boolean('is_featured')->default(false); // Indique si le code est mis en avant
            $table->timestamps(); // Champs created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promocodes');
    }
};
