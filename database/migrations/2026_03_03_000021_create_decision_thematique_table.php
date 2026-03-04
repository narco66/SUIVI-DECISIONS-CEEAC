<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table pivot : decision_thematique (Many-to-Many)
 * Permet d'associer plusieurs thématiques à une décision.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('decision_thematique', function (Blueprint $table) {
            $table->foreignId('decision_id')->constrained('decisions')->cascadeOnDelete();
            $table->foreignId('thematique_id')->constrained('thematiques')->cascadeOnDelete();
            $table->primary(['decision_id', 'thematique_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('decision_thematique');
    }
};
