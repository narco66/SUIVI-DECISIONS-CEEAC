<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('decision_objectif', function (Blueprint $table) {
            $table->id();
            $table->foreignId('decision_id')->constrained('decisions')->cascadeOnDelete();
            $table->foreignId('objectif_id')->constrained('objectifs_strategiques')->cascadeOnDelete();
            $table->unique(['decision_id', 'objectif_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('decision_objectif');
    }
};
