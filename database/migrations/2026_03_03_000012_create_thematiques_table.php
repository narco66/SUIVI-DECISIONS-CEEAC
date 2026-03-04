<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table : thematiques
 * Tags thématiques pour classifier les décisions (Paix, Économie, Intégration, etc.)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('thematiques', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('libelle');
            $table->string('couleur', 7)->default('#003F87')->comment('Couleur HEX pour l\'UI');
            $table->text('description')->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('thematiques');
    }
};
