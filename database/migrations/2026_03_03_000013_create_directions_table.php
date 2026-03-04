<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table : directions
 * Directions techniques et d'appui/soutien de la Commission.
 * Incluant aussi les départements Commissaires.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('directions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('sigle', 30)->nullable()->comment('Sigle: DJAP, DPP, etc.');
            $table->string('libelle');
            $table->enum('type', ['technique', 'appui_soutien', 'departement_commissaire', 'cabinet', 'presidence'])
                  ->default('technique')
                  ->comment('Type de structure');
            $table->text('mission')->nullable();
            $table->foreignId('responsable_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('actif')->default(true);
            $table->unsignedSmallInteger('ordre')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('directions');
    }
};
