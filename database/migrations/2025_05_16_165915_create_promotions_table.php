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
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Titre de la promotion
            $table->text('description')->nullable(); // Description de la promotion
            $table->decimal('price', 8, 2)->nullable(); // Prix de la promotion
            $table->decimal('original_price', 8, 2)->nullable(); // Prix original avant promotion
            $table->date('start_date'); // Date de début de la promotion
            $table->date('end_date'); // Date de fin de la promotion
            $table->timestamps();
            
          $table->unsignedBigInteger('partenaires_id'); // Clé étrangère vers la table partenaires
            // Définir la clé étrangère
            $table->foreign('partenaires_id')->references('id')->on('partenaires')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
