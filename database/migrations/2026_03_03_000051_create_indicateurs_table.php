<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indicateurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('action_id')->constrained('actions')->cascadeOnDelete();
            $table->string('titre', 300);
            $table->text('description')->nullable();
            $table->string('unite', 100)->nullable();         // %, nb, FCFA, etc.
            $table->decimal('baseline', 15, 2)->default(0);   // valeur de départ
            $table->decimal('cible', 15, 2)->nullable();       // valeur cible SMART
            $table->decimal('valeur_actuelle', 15, 2)->default(0);
            $table->enum('type', ['quantitatif', 'qualitatif'])->default('quantitatif');
            $table->enum('frequence_mesure', ['mensuelle', 'trimestrielle', 'semestrielle', 'annuelle'])
                  ->default('trimestrielle');
            $table->boolean('actif')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indicateurs');
    }
};
