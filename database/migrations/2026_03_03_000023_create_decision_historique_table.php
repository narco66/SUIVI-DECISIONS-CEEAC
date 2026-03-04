<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table : decision_historique
 * Trace tous les changements de statut d'une décision (workflow).
 * Immutable: pas de soft delete, pas de update.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('decision_historique', function (Blueprint $table) {
            $table->id();
            $table->foreignId('decision_id')->constrained('decisions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users');
            $table->string('statut_avant', 50)->nullable();
            $table->string('statut_apres', 50);
            $table->text('commentaire')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['decision_id', 'created_at'], 'idx_historique_decision');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('decision_historique');
    }
};
