<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table : decisions
 * ═══════════════════════════════════════════════════════════════
 * Entité centrale du système. Représente toute décision émise
 * par une instance de la CEEAC (Sommet, CDM, CPRP, etc.).
 *
 * Workflow : draft → soumis → valide_commissaire → consolide_cabinet
 *            → valide_vp → valide_president → publie → cloture
 *
 * Règles métier clés :
 * - Une décision est immuable une fois "publiee" (seul un admin peut corriger).
 * - Chaque changement de statut génère une entrée dans audit_logs.
 * - Le soft delete est activé pour conserver l'historique.
 * ═══════════════════════════════════════════════════════════════
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('decisions', function (Blueprint $table) {
            $table->id();

            // ── Référence & identification ──
            $table->string('numero_reference', 80)->unique()->comment('N° officiel: DEC-SOMMET-2025-001');
            $table->string('titre')->comment('Titre officiel de la décision');
            $table->text('objet')->nullable()->comment('Objet / résumé exécutif');
            $table->text('contenu')->nullable()->comment('Texte intégral si disponible');

            // ── Classification ──
            $table->foreignId('instance_id')->constrained('instances')->comment('Instance émettrice');
            $table->foreignId('type_acte_id')->constrained('types_actes')->comment('Type: Décision, Directive...');

            // ── Date & session ──
            $table->date('date_adoption')->comment('Date d\'adoption par l\'instance');
            $table->date('date_publication')->nullable()->comment('Date de publication officielle');
            $table->date('date_echeance')->nullable()->comment('Échéance globale de mise en oeuvre');
            $table->string('session_reference', 100)->nullable()->comment('Ref. session/réunion source');
            $table->string('lieu_adoption', 150)->nullable();

            // ── Workflow (statut) ──
            $table->enum('statut', [
                'draft',                // En cours de rédaction
                'soumis',               // Soumis pour validation
                'valide_commissaire',   // Validé par le Commissaire
                'consolide_cabinet',    // Consolidé par le Cabinet du Président
                'valide_vp',            // Validé par le Vice-Président
                'valide_president',     // Validé par le Président
                'publie',               // Publié (visible aux directions)
                'rejete',               // Rejeté (retour au précédent)
                'cloture',              // Clôturé (archivé)
            ])->default('draft');

            $table->text('motif_rejet')->nullable()->comment('Motif si rejeté');

            // ── Priorité & suivi ──
            $table->enum('priorite', ['basse', 'normale', 'haute', 'urgente'])->default('normale');
            $table->unsignedTinyInteger('taux_execution')->default(0)->comment('% global calculé depuis actions');

            // ── Acteurs / responsabilités ──
            $table->foreignId('created_by')->constrained('users')->comment('Agent ayant saisi la décision');
            $table->foreignId('direction_pilote_id')->nullable()->constrained('directions')->nullOnDelete()
                  ->comment('Direction chef de file pour la mise en oeuvre');
            $table->foreignId('commissaire_id')->nullable()->constrained('users')->nullOnDelete()
                  ->comment('Commissaire responsable du département');
            $table->foreignId('valide_par_id')->nullable()->constrained('users')->nullOnDelete()
                  ->comment('Dernier validateur');
            $table->timestamp('valide_a')->nullable();

            // ── Métadonnées ──
            $table->boolean('confidentiel')->default(false)->comment('Si true: visible uniquement par rôles autorisés');
            $table->string('langue', 10)->default('fr')->comment('fr, en, pt, es');

            $table->timestamps();
            $table->softDeletes();

            // ── Index de performance ──
            $table->index(['statut', 'date_echeance'], 'idx_decisions_statut_echeance');
            $table->index(['instance_id', 'date_adoption'], 'idx_decisions_instance_date');
            $table->index('created_by', 'idx_decisions_created_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('decisions');
    }
};
