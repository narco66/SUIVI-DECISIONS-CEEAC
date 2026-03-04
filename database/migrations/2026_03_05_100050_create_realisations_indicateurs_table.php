<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('realisations_indicateurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('indicateur_id')->constrained('indicateurs_strategiques')->cascadeOnDelete();
            $table->unsignedSmallInteger('annee');
            $table->unsignedTinyInteger('trimestre')->nullable(); // 1–4, null = mesure annuelle
            $table->decimal('valeur_realisee', 15, 2);
            $table->enum('rag_statut', ['rouge', 'orange', 'vert'])->nullable();
            $table->text('observation')->nullable();
            $table->string('preuve_path', 500)->nullable();
            $table->string('preuve_original_name', 255)->nullable();
            $table->foreignId('saisie_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('saisie_le')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('realisations_indicateurs');
    }
};
