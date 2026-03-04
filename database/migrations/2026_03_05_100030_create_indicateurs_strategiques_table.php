<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indicateurs_strategiques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('objectif_id')->constrained('objectifs_strategiques')->cascadeOnDelete();
            $table->string('code', 30)->unique();
            $table->string('libelle', 500);
            $table->text('description')->nullable();
            $table->string('unite', 100)->nullable();
            $table->decimal('baseline_valeur', 15, 2)->nullable();
            $table->unsignedSmallInteger('baseline_annee')->nullable();
            $table->enum('frequence', ['mensuelle', 'trimestrielle', 'semestrielle', 'annuelle'])->default('annuelle');
            $table->string('source_verification', 500)->nullable();
            $table->text('methode_collecte')->nullable();
            $table->foreignId('responsable_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('actif')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indicateurs_strategiques');
    }
};
