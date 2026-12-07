<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('audits', function (Blueprint $table): void {
            $table->boolean('terbit_sertifikat')->default(false)->after('completed_at');
            $table->string('nomor_sertifikat')->nullable()->after('terbit_sertifikat');
            $table->date('tanggal_terbit_sertifikat')->nullable()->after('nomor_sertifikat');
            $table->string('file_sertifikat')->nullable()->after('tanggal_terbit_sertifikat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('audits', function (Blueprint $table): void {
            $table->dropColumn(['terbit_sertifikat', 'nomor_sertifikat', 'tanggal_terbit_sertifikat', 'file_sertifikat']);
        });
    }
};
