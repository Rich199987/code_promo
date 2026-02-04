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
       
        Schema::create('actualites', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Titre de l'actualité
            $table->text('content'); // Contenu de l'actualité
            $table->string('image')->nullable(); // Image associée à l'actualité
            $table->date('published_date'); // Date de publication
            $table->timestamps(); // Champs created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actualites');
    }
};
