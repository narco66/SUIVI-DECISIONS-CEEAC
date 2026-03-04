<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('action_id')->constrained('actions')->cascadeOnDelete();
            $table->string('ligne_budgetaire', 200)->nullable();
            $table->string('exercice', 10)->default(date('Y'));
            $table->decimal('montant_previsionnel', 15, 2)->default(0);
            $table->decimal('montant_engage', 15, 2)->default(0);
            $table->decimal('montant_realise', 15, 2)->default(0);
            // Validation CFC (RG02 : modification >= 5% => nouvelle validation)
            $table->enum('statut_validation', ['en_attente', 'valide_cfc', 'rejete'])
                  ->default('en_attente');
            $table->foreignId('valide_par')->nullable()->constrained('users')->nullOnDelete();
            $table->date('date_validation')->nullable();
            $table->text('observations')->nullable();
            $table->text('motif_rejet')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};
