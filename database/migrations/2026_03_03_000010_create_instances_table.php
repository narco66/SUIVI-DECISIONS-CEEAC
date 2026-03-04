<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table : instances
 * Représente les organes de décision (Sommet des Chefs d'État, Conseil des Ministres, etc.)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instances', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique()->comment('Code court: SOMMET, CDM, CPRP...');
            $table->string('libelle')->comment('Libellé complet de l\'instance');
            $table->text('description')->nullable();
            $table->boolean('actif')->default(true);
            $table->unsignedSmallInteger('ordre')->default(0)->comment('Ordre d\'affichage');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instances');
    }
};
