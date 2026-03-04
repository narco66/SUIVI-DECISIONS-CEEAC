<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table : documents (GED)
 * Stockage sécurisé des documents justificatifs.
 * Fichiers stockés hors webroot (disk: private).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('decision_id')->constrained('decisions')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users');
            $table->string('titre')->comment('Titre lisible du document');
            $table->text('description')->nullable();
            $table->string('fichier_path')->comment('Chemin relatif dans le disk private');
            $table->string('fichier_nom_original')->comment('Nom d\'origine du fichier uploadé');
            $table->string('fichier_mime', 100)->nullable()->comment('MIME type');
            $table->unsignedBigInteger('fichier_taille')->nullable()->comment('Taille en octets');
            $table->enum('categorie', [
                'decision_officielle',
                'rapport',
                'correspondance',
                'justificatif',
                'autre',
            ])->default('autre');
            $table->unsignedSmallInteger('version')->default(1);
            $table->boolean('confidentiel')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['decision_id', 'categorie'], 'idx_docs_decision_cat');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
