<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Enrichissement de la table users avec les champs métier CEEAC.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('matricule', 30)->nullable()->unique()->after('name')->comment('Matricule agent CEEAC');
            $table->string('titre', 100)->nullable()->after('matricule')->comment('Titre/fonction: Directeur, Commissaire...');
            $table->foreignId('direction_id')->nullable()->after('titre')->constrained('directions')->nullOnDelete();
            $table->string('telephone', 30)->nullable()->after('direction_id');
            $table->boolean('actif')->default(true)->after('telephone');
            $table->timestamp('dernier_acces_at')->nullable()->after('actif');
            $table->string('avatar', 255)->nullable()->after('dernier_acces_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['direction_id']);
            $table->dropColumn([
                'matricule', 'titre', 'direction_id',
                'telephone', 'actif', 'dernier_acces_at', 'avatar',
            ]);
        });
    }
};
