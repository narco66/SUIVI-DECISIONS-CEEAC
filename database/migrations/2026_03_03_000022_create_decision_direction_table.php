<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table pivot : decision_direction
 * Directions impliquées dans la mise en oeuvre d'une décision.
 * Permet d'affecter plusieurs directions avec un rôle distinct (pilote / associée).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('decision_direction', function (Blueprint $table) {
            $table->id();
            $table->foreignId('decision_id')->constrained('decisions')->cascadeOnDelete();
            $table->foreignId('direction_id')->constrained('directions')->cascadeOnDelete();
            $table->enum('role', ['pilote', 'associee', 'pour_information'])->default('associee');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['decision_id', 'direction_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('decision_direction');
    }
};
