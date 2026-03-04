<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cibles_indicateurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('indicateur_id')->constrained('indicateurs_strategiques')->cascadeOnDelete();
            $table->unsignedSmallInteger('annee');
            $table->decimal('valeur_cible', 15, 2);
            $table->text('note')->nullable();
            $table->unique(['indicateur_id', 'annee']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cibles_indicateurs');
    }
};
