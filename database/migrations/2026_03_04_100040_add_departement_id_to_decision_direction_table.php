<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('decision_direction', function (Blueprint $table) {
            // Nullable pour rétrocompatibilité avec les enregistrements existants
            $table->foreignId('departement_id')->nullable()->after('direction_id')
                  ->constrained('departements')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('decision_direction', function (Blueprint $table) {
            $table->dropForeign(['departement_id']);
            $table->dropColumn('departement_id');
        });
    }
};
