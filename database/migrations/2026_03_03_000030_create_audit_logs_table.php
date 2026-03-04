<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table : audit_logs
 * ══════════════════════════════════════════════════════════
 * Journal d'audit immuable de toutes les actions critiques.
 * - Pas de soft delete (immuable par conception)
 * - Pas de mise à jour (append-only)
 * - Capture : user, action, entité, valeurs avant/après, IP, UA
 * ══════════════════════════════════════════════════════════
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()
                  ->comment('NULL si action système automatique');
            $table->string('action', 80)->comment('create, update, delete, validate, reject, download, login, logout...');
            $table->string('model_type', 100)->nullable()->comment('App\\Models\\Decision, App\\Models\\Document...');
            $table->unsignedBigInteger('model_id')->nullable()->comment('ID de l\'entité concernée');
            $table->json('old_values')->nullable()->comment('Valeurs avant modification');
            $table->json('new_values')->nullable()->comment('Valeurs après modification');
            $table->text('description')->nullable()->comment('Description lisible de l\'action');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('url', 2048)->nullable();
            $table->string('method', 10)->nullable()->comment('GET, POST, PUT, DELETE...');
            $table->json('tags')->nullable()->comment('Tags libres pour filtrage: [securite, budget, ged]');
            $table->timestamp('created_at')->useCurrent();

            // Index pour recherche rapide
            $table->index(['model_type', 'model_id'], 'idx_audit_model');
            $table->index(['user_id', 'created_at'], 'idx_audit_user_date');
            $table->index('action', 'idx_audit_action');
            $table->index('created_at', 'idx_audit_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
