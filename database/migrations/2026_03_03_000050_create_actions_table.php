<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('decision_id')->constrained('decisions')->cascadeOnDelete();
            $table->string('titre', 300);
            $table->text('description')->nullable();
            $table->foreignId('direction_id')->constrained('directions');
            $table->foreignId('responsable_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('date_debut');
            $table->date('date_fin_prevue');
            $table->date('date_fin_reelle')->nullable();
            $table->enum('statut', ['planifiee', 'en_cours', 'terminee', 'en_retard', 'annulee'])
                  ->default('planifiee');
            $table->decimal('taux_avancement', 5, 2)->default(0.00);
            $table->decimal('budget_previsionnel', 15, 2)->nullable();
            $table->enum('priorite', ['haute', 'normale', 'basse'])->default('normale');
            $table->text('observations')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actions');
    }
};
