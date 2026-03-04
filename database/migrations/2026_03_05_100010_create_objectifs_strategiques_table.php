<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('objectifs_strategiques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cadre_id')->constrained('cadres_strategiques')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('objectifs_strategiques')->nullOnDelete();
            $table->string('code', 30);
            $table->string('libelle', 500);
            $table->text('description')->nullable();
            $table->enum('niveau', ['impact', 'effet', 'produit', 'activite', 'sous_activite'])->default('effet');
            $table->unsignedSmallInteger('ordre')->default(0);
            $table->boolean('actif')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('objectifs_strategiques');
    }
};
