<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('decisions', function (Blueprint $table) {
            $table->string('scan_path')->nullable()->after('langue');
            $table->string('scan_original_name')->nullable()->after('scan_path');
            $table->string('scan_mime', 100)->nullable()->after('scan_original_name');
            $table->unsignedInteger('scan_size')->nullable()->after('scan_mime');
            $table->foreignId('scan_uploaded_by')->nullable()->after('scan_size')
                  ->constrained('users')->nullOnDelete();
            $table->timestamp('scan_uploaded_at')->nullable()->after('scan_uploaded_by');
        });
    }

    public function down(): void
    {
        Schema::table('decisions', function (Blueprint $table) {
            $table->dropForeign(['scan_uploaded_by']);
            $table->dropColumn([
                'scan_path', 'scan_original_name', 'scan_mime',
                'scan_size', 'scan_uploaded_by', 'scan_uploaded_at',
            ]);
        });
    }
};
